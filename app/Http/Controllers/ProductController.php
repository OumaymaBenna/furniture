<?php

namespace App\Http\Controllers;

use App\Models\Product; // Add this line to import the Product model
use Illuminate\Http\Request;

class ProductController extends Controller
{
    $products = Product::all();
    return view('products.index', compact('products'));
}

// Exemple de redirection dans un autre contrôleur
public function store(Request $request)
{
    Product::create($request->all());
    return redirect()->route('products.index'); 
}
