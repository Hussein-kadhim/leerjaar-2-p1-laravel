<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\ProductPerLeverancier;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Validator;

class GeleverdProductController extends Controller
{
    private ProductPerLeverancier $productPerLeverancierModel;

    public function __construct(?ProductPerLeverancier $productPerLeverancierModel = null)
    {
        $this->productPerLeverancierModel = $productPerLeverancierModel ?? new ProductPerLeverancier();
    }

    /**
     * BE-Opdracht 05 - Scenario 01 & Scenario 03:
     * Overzicht geleverde producten binnen een optioneel tijdsvak (max 4 per pagina),
     * inclusief server-side datumvalidatie en businesslogica (filiaal bestaat sinds 2022).
     */
    public function index(Request $request)
    {
        $startDatum = $request->query('start_datum');
        $eindDatum = $request->query('eind_datum');
        $heeftFilter = ($startDatum !== null && $startDatum !== '') || ($eindDatum !== null && $eindDatum !== '');

        $validatieFouten = [];

        if ($heeftFilter) {
            $validator = Validator::make(
                [
                    'start_datum' => $startDatum,
                    'eind_datum' => $eindDatum,
                ],
                [
                    'start_datum' => ['required', 'date', 'after_or_equal:2022-01-01', 'before_or_equal:today'],
                    'eind_datum' => ['required', 'date', 'after_or_equal:2022-01-01', 'after_or_equal:start_datum', 'before_or_equal:today'],
                ],
                [
                    'start_datum.required' => 'Vul een startdatum in.',
                    'start_datum.date' => 'De startdatum is geen geldige datum.',
                    'start_datum.after_or_equal' => 'Het filiaal van Jamin bestaat sinds 2022. De startdatum mag niet vóór 01-01-2022 liggen.',
                    'start_datum.before_or_equal' => 'De startdatum mag niet in de toekomst liggen.',
                    'eind_datum.required' => 'Vul een einddatum in.',
                    'eind_datum.date' => 'De einddatum is geen geldige datum.',
                    'eind_datum.after_or_equal' => 'De einddatum moet vanaf 01-01-2022 en op of na de startdatum liggen.',
                    'eind_datum.before_or_equal' => 'De einddatum mag niet in de toekomst liggen.',
                ]
            );

            if ($validator->fails()) {
                $validatieFouten = $validator->errors()->all();
                $producten = new LengthAwarePaginator([], 0, 4, 1);

                return view('geleverde_producten.index', [
                    'producten' => $producten,
                    'startDatum' => $startDatum,
                    'eindDatum' => $eindDatum,
                    'validatieFouten' => $validatieFouten,
                ]);
            }
        }

        $producten = $this->productPerLeverancierModel->getGeleverdeProductenPaginated(
            $heeftFilter ? $startDatum : null,
            $heeftFilter ? $eindDatum : null,
            4
        );

        return view('geleverde_producten.index', [
            'producten' => $producten,
            'startDatum' => $startDatum,
            'eindDatum' => $eindDatum,
            'validatieFouten' => $validatieFouten,
        ]);
    }

    /**
     * BE-Opdracht 05 - Scenario 02:
     * Specificatie geleverde producten voor één product binnen het geselecteerde tijdsvak.
     */
    public function specificatie(Request $request, int $productId)
    {
        $startDatum = $request->query('start_datum');
        $eindDatum = $request->query('eind_datum');

        $start = (!empty($startDatum) && strtotime($startDatum)) ? $startDatum : null;
        $eind = (!empty($eindDatum) && strtotime($eindDatum)) ? $eindDatum : null;

        $leveringen = $this->productPerLeverancierModel->getSpecificatieProduct($productId, $start, $eind);

        if (empty($leveringen)) {
            return redirect()->route('geleverde-producten.index', array_filter([
                'start_datum' => $start,
                'eind_datum' => $eind,
            ]))->with('error_melding', 'Er zijn geen leveringen gevonden voor dit product in deze periode.');
        }

        $productInfo = $leveringen[0];
        $totaalGeleverd = array_reduce($leveringen, fn ($carry, $item) => $carry + (int) ($item->Aantal ?? 0), 0);

        try {
            $allergenen = Allergeen::getByProductId($productId);
        } catch (\Throwable $e) {
            $allergenen = collect();
        }

        return view('geleverde_producten.specificatie', [
            'productInfo' => $productInfo,
            'leveringen' => $leveringen,
            'totaalGeleverd' => $totaalGeleverd,
            'allergenen' => $allergenen,
            'startDatum' => $start,
            'eindDatum' => $eind,
        ]);
    }
}
