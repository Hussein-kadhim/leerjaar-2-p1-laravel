<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;

class ProductPerLeverancier extends Model
{
    use HasFactory;

    protected $table = 'ProductPerLeverancier';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'LeverancierId',
        'ProductId',
        'DatumLevering',
        'Aantal',
        'DatumEerstVolgendeLevering',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    /**
     * Relatie naar Leverancier.
     */
    public function leverancier(): BelongsTo
    {
        return $this->belongsTo(Leverancier::class, 'LeverancierId', 'Id');
    }

    /**
     * Relatie naar Product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'ProductId', 'Id');
    }

    /**
     * Haalt details op voor het levering product scherm (Wireframe-04) via de Models.
     */
    public static function getProductLeveringDetails(int $leverancierId, int $productId): ?object
    {
        $product = Product::find($productId);
        $leverancier = Leverancier::find($leverancierId);

        if (!$product || !$leverancier) {
            return null;
        }

        return (object) [
            'ProductId' => $product->Id,
            'ProductNaam' => $product->Naam,
            'ProductIsActief' => (bool) $product->IsActief,
            'LeverancierId' => $leverancier->Id,
            'LeverancierNaam' => $leverancier->Naam,
            'ContactPersoon' => $leverancier->ContactPersoon,
            'Mobiel' => $leverancier->Mobiel,
        ];
    }

    /**
     * Voegt een levering toe en verhoogt de magazijnvoorraad via Eloquent Models.
     */
    public static function voegLeveringToe(int $leverancierId, int $productId, int $aantal, ?string $datumEerstvolgende = null): bool
    {
        // 1. Nieuwe levering opslaan via Model
        self::create([
            'LeverancierId' => $leverancierId,
            'ProductId' => $productId,
            'DatumLevering' => now()->toDateString(),
            'Aantal' => $aantal,
            'DatumEerstVolgendeLevering' => $datumEerstvolgende,
            'IsActief' => 1,
            'DatumAangemaakt' => now(),
            'DatumGewijzigd' => now(),
        ]);

        // 2. Magazijnvoorraad bijwerken via Model Magazijn
        $magazijn = Magazijn::where('ProductId', $productId)->first();
        if ($magazijn) {
            $magazijn->AantalAanwezig = ($magazijn->AantalAanwezig ?? 0) + $aantal;
            $magazijn->DatumGewijzigd = now();
            $magazijn->save();
        }

        return true;
    }

    /**
     * BE-Opdracht 05 - Scenario 01 & 03:
     * Haalt geleverde producten op binnen een optioneel tijdsvak (tot en met vandaag),
     * gesorteerd (A-Z) op naam Leverancier, met totaal geleverd per product en
     * server-side pagination (max 4 per pagina) via Stored Procedures (PDO) met fallback.
     */
    public function getGeleverdeProductenPaginated(?string $startDatum = null, ?string $eindDatum = null, int $perPage = 4): LengthAwarePaginator
    {
        $page = max(1, (int) Request::get('page', 1));
        $offset = ($page - 1) * $perPage;
        $start = !empty($startDatum) ? $startDatum : null;
        $eind = !empty($eindDatum) ? $eindDatum : null;

        // 1. Probeer via Stored Procedures (PDO)
        try {
            $items = DB::select('CALL spGetGeleverdeProductenOverzicht(?, ?, ?, ?)', [
                $start,
                $eind,
                $perPage,
                $offset,
            ]);

            $countResult = DB::select('CALL spCountGeleverdeProductenOverzicht(?, ?)', [
                $start,
                $eind,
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
            // Fallback via QueryBuilder indien stored procedure niet beschikbaar is
        }

        // 2. Fallback via QueryBuilder
        try {
            $baseQuery = DB::table('ProductPerLeverancier as ppl')
                ->join('Leverancier as l', 'ppl.LeverancierId', '=', 'l.Id')
                ->join('Product as p', 'ppl.ProductId', '=', 'p.Id')
                ->whereDate('ppl.DatumLevering', '<=', now()->toDateString());

            if ($start !== null) {
                $baseQuery->whereDate('ppl.DatumLevering', '>=', $start);
            }
            if ($eind !== null) {
                $baseQuery->whereDate('ppl.DatumLevering', '<=', $eind);
            }

            $grouped = (clone $baseQuery)
                ->select([
                    'l.Id as LeverancierId',
                    'l.Naam as LeverancierNaam',
                    'l.ContactPersoon',
                    'p.Id as ProductId',
                    'p.Naam as ProductNaam',
                    DB::raw('SUM(ppl.Aantal) as TotaalGeleverd'),
                ])
                ->groupBy('l.Id', 'l.Naam', 'l.ContactPersoon', 'p.Id', 'p.Naam')
                ->orderBy('l.Naam', 'asc')
                ->orderBy('p.Naam', 'asc');

            $all = $grouped->get();
            $total = $all->count();
            $items = $all->slice($offset, $perPage)->values()->all();

            return new LengthAwarePaginator(
                $items,
                $total,
                $perPage,
                $page,
                ['path' => Request::url(), 'query' => Request::query()]
            );
        } catch (\Throwable $e) {
            return new LengthAwarePaginator([], 0, $perPage, $page);
        }
    }

    /**
     * BE-Opdracht 05 - Scenario 02:
     * Haalt de specificatie (alle leveringen + leveringsdata en aantallen) op voor één product
     * binnen het gekozen tijdsvak via Stored Procedure spGetSpecificatieGeleverdProduct.
     */
    public function getSpecificatieProduct(int $productId, ?string $startDatum = null, ?string $eindDatum = null): array
    {
        $start = !empty($startDatum) ? $startDatum : null;
        $eind = !empty($eindDatum) ? $eindDatum : null;

        // 1. Probeer via Stored Procedure (PDO)
        try {
            return DB::select('CALL spGetSpecificatieGeleverdProduct(?, ?, ?)', [
                $productId,
                $start,
                $eind,
            ]);
        } catch (\Throwable $e) {
            // Fallback via QueryBuilder
        }

        // 2. Fallback via QueryBuilder
        try {
            $query = DB::table('ProductPerLeverancier as ppl')
                ->join('Product as p', 'ppl.ProductId', '=', 'p.Id')
                ->join('Leverancier as l', 'ppl.LeverancierId', '=', 'l.Id')
                ->where('p.Id', $productId)
                ->whereDate('ppl.DatumLevering', '<=', now()->toDateString())
                ->select([
                    'p.Id as ProductId',
                    'p.Naam as ProductNaam',
                    'p.Barcode',
                    'l.Id as LeverancierId',
                    'l.Naam as LeverancierNaam',
                    'l.ContactPersoon',
                    'l.Mobiel',
                    'ppl.DatumLevering',
                    'ppl.Aantal',
                ])
                ->orderBy('ppl.DatumLevering', 'desc');

            if ($start !== null) {
                $query->whereDate('ppl.DatumLevering', '>=', $start);
            }
            if ($eind !== null) {
                $query->whereDate('ppl.DatumLevering', '<=', $eind);
            }

            return $query->get()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
