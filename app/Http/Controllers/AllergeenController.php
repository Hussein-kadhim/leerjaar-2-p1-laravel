<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\Product;
use Illuminate\Http\Request;

class AllergeenController extends Controller
{
    private $allergeenModel;

    public function __construct(?Allergeen $allergeenModel = null)
    {
        $this->allergeenModel = $allergeenModel ?? new Allergeen();
    }

    public function show($productId)
    {
        // Product ophalen via Model Product
        $product = Product::find($productId);

        // Allergenen ophalen via Model Allergeen
        $allergenen = Allergeen::getByProductId((int) $productId);

        // Controleren of er allergenen zijn
        $heeftAllergenen = count($allergenen) > 0;
        $geenAllergenenMelding = "";

        if (!$heeftAllergenen) {
            $geenAllergenenMelding = "In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken";
        }

        return view('allergeen.show', [
            'product' => $product,
            'allergenen' => $allergenen,
            'heeftAllergenen' => $heeftAllergenen,
            'geenAllergenenMelding' => $geenAllergenenMelding
        ]);
    }

    /**
     * BE-Opdracht 04 - Scenario 01:
     * Toont het overzicht van producten die allergenen bevatten, gesorteerd (A-Z) op naam product.
     * Bevat een keuzelijst om te filteren op allergeen en server-side pagination (max 4 per pagina).
     */
    public function overzicht(Request $request)
    {
        $allergeenId = $request->query('allergeen_id');
        $allergeenId = !empty($allergeenId) ? (int) $allergeenId : null;

        // Alle allergenen ophalen voor de keuzelijst
        try {
            $allergenen = Allergeen::orderBy('Naam', 'asc')->get();
        } catch (\Throwable $e) {
            $allergenen = collect();
        }

        // Producten met allergenen ophalen (max 4 per pagina) via geïnjecteerd model
        $producten = $this->allergeenModel->getProductAllergenenPaginated($allergeenId, 4);

        return view('allergeen.overzicht', [
            'producten' => $producten,
            'allergenen' => $allergenen,
            'geselecteerdAllergeenId' => $allergeenId,
        ]);
    }

    /**
     * BE-Opdracht 04 - Scenario 02 & Scenario 03:
     * Toont leveranciergegevens en contact-/adresgegevens van een geselecteerd product.
     * Toont waarschuwing "Er is zijn geen adresgegevens bekent" indien geen adres gekoppeld is.
     */
    public function leverancierDetails($productId)
    {
        $leverancier = $this->allergeenModel->getLeverancierDetailsByProductId((int) $productId);

        if (!$leverancier) {
            return redirect()->route('allergeen.overzicht')
                ->with('error_melding', 'Geen leveranciergegevens gevonden voor dit product.');
        }

        $heeftAdres = !empty($leverancier->ContactId) && (!empty($leverancier->Stad) || !empty($leverancier->Straat));

        return view('allergeen.leverancier', [
            'leverancier' => $leverancier,
            'heeftAdres' => $heeftAdres,
            'productId' => (int) $productId,
        ]);
    }
}

