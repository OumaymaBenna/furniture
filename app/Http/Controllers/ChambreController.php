<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;

class ChambreController extends Controller
{
    public function index()
    {
        $products = Product::all();
    return view('chambre', compact('products'));
        // Vous pouvez passer des données à votre vue ici
        $produits = [
            [
                'nom' => 'Lit Double en Bois Massif',
                'prix' => 1599,
                'image' => 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91',
                'rating' => 5
            ],
            // Ajoutez d'autres produits...
        ];

        return view('chambre', [
            'produits' => $produits
        ]);
    }
}