<?php

namespace App\Http\Controllers;

use App\Models\CuisineProduct; // Si vous avez créé le modèle
use Illuminate\Http\Request;

class CuisineController extends Controller
{
    // Afficher tous les meubles de cuisine
    public function index()
    {
        $products = CuisineProduct::latest()->paginate(9);
        return view('cuisine');
    }

    // Afficher un produit spécifique
    public function show($slug)
    {
        $product = CuisineProduct::where('slug', $slug)->firstOrFail();
        return view('cuisine.show', compact('product'));
    }

    public function run()
    {
        CuisineProduct::create([
            'name' => 'Table de cuisine en chêne',
            'slug' => 'table-cuisine-chene',
            'price' => 349.99,
            'material' => 'Bois massif',
            'description' => 'Table robuste pour 6 personnes, finition anti-taches.'
        ]);
    }}