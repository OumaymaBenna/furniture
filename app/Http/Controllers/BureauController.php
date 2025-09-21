<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BureauController extends Controller
{
    public function index()
    {
        $produits = [
            // Votre liste de produits ici
        ];

        return view('bureau', [
            'produits' => $produits,
            'titrePage' => 'Mobilier de Bureau',
            'descriptionPage' => 'Créez un espace de travail inspirant avec nos meubles de bureau tunisiens haut de gamme'
        ]);
    }
}