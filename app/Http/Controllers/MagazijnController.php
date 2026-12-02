<?php

namespace App\Http\Controllers;

use App\Models\Magazijn;

class MagazijnController extends Controller
{
    private $magazijnModel;

    public function __construct(Magazijn $magazijnModel)
    {
        $this->magazijnModel = $magazijnModel;
    }

    public function index()
    {
        // Haal alle producten op met de magazijn voorraad via Model Magazijn
        $producten = $this->magazijnModel->getMagazijnOverzicht();

        return view('magazijn.index', [
            'producten' => $producten
        ]);
    }
}
