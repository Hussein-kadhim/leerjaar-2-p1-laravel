<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;

class Allergeen extends Model
{
    use HasFactory;

    protected $table = 'Allergeen';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Naam',
        'Omschrijving',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    public function productAllergenen(): HasMany
    {
        return $this->hasMany(ProductPerAllergeen::class, 'AllergeenId', 'Id');
    }

    /**
     * Haalt alle allergenen op voor een specifiek product.
     */
    public static function getByProductId(int $productId)
    {
        return self::join('ProductPerAllergeen', 'Allergeen.Id', '=', 'ProductPerAllergeen.AllergeenId')
            ->where('ProductPerAllergeen.ProductId', $productId)
            ->select('Allergeen.Naam', 'Allergeen.Omschrijving')
            ->orderBy('Allergeen.Naam', 'asc')
            ->get();
    }

    /**
     * Opdracht 4 - Scenario 01:
     * Haalt producten met allergenen op, optioneel gefilterd op allergeen,
     * gesorteerd op Naam Product (A-Z) met server-side pagination (max 4 per pagina).
     * Gebruikt Stored Procedure spGetProductAllergenenOverzicht met Eloquent fallback.
     */
    public static function getProductAllergenenPaginated(?int $allergeenId = null, int $perPage = 4)
    {
        $page = (int) Request::get('page', 1);
        $offset = ($page - 1) * $perPage;

        // 1. Probeer via Stored Procedures
        try {
            $items = DB::select('CALL spGetProductAllergenenOverzicht(?, ?, ?)', [
                $allergeenId ?: null,
                $perPage,
                $offset,
            ]);

            $countResult = DB::select('CALL spCountProductAllergenenOverzicht(?)', [
                $allergeenId ?: null,
            ]);

            $total = !empty($countResult) ? (int) $countResult[0]->TotalCount : count($items);

            return new LengthAwarePaginator(
                $items,
                $total,
                $perPage,
                $page,
                ['path' => Request::url(), 'query' => Request::query()]
            );
        } catch (\Throwable $e) {
            // Stored procedure niet beschikbaar of database offline, fallback via QueryBuilder
        }

        // 2. Fallback via QueryBuilder
        try {
            $query = DB::table('ProductPerAllergeen as ppa')
                ->join('Product as p', 'ppa.ProductId', '=', 'p.Id')
                ->join('Allergeen as a', 'ppa.AllergeenId', '=', 'a.Id')
                ->leftJoin('Magazijn as m', 'p.Id', '=', 'm.ProductId')
                ->select([
                    'p.Id as ProductId',
                    'p.Naam as ProductNaam',
                    'a.Id as AllergeenId',
                    'a.Naam as AllergeenNaam',
                    'a.Omschrijving as Omschrijving',
                    'm.AantalAanwezig',
                ])
                ->orderBy('p.Naam', 'asc')
                ->orderBy('a.Naam', 'asc');

            if (!empty($allergeenId)) {
                $query->where('a.Id', $allergeenId);
            }

            return $query->paginate($perPage);
        } catch (\Throwable $e) {
            return new LengthAwarePaginator([], 0, $perPage, $page);
        }
    }

    /**
     * Opdracht 4 - Scenario 02 & Scenario 03:
     * Haalt leverancier- en adresgegevens op voor een specifiek product via Stored Procedure
     * spGetLeverancierDetailsByProductId met fallback.
     */
    public static function getLeverancierDetailsByProductId(int $productId): ?object
    {
        // 1. Probeer via Stored Procedure
        try {
            $result = DB::select('CALL spGetLeverancierDetailsByProductId(?)', [$productId]);
            if (!empty($result)) {
                return $result[0];
            }
        } catch (\Throwable $e) {
            // Stored procedure niet beschikbaar
        }

        // 2. Fallback via QueryBuilder
        try {
            return DB::table('Product as p')
                ->join('ProductPerLeverancier as ppl', 'p.Id', '=', 'ppl.ProductId')
                ->join('Leverancier as l', 'ppl.LeverancierId', '=', 'l.Id')
                ->leftJoin('Contact as c', 'l.ContactId', '=', 'c.Id')
                ->where('p.Id', $productId)
                ->select([
                    'p.Id as ProductId',
                    'p.Naam as ProductNaam',
                    'l.Id as LeverancierId',
                    'l.Naam as LeverancierNaam',
                    'l.ContactPersoon',
                    'l.Mobiel',
                    'l.ContactId',
                    'c.Stad',
                    'c.Straat',
                    'c.Huisnummer',
                    'c.Postcode',
                ])
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
