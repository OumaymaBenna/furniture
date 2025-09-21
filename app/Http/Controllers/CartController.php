<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Affiche le contenu du panier
    public function index()
    {

        $cart = session()->get('cart', []);
        return view('cart.index'); // Ensure you have a corresponding Blade view
    }

    // Ajoute un produit au panier
    public function add(Request $request, $id)
    {
        // Simuler un produit (en réalité, tu peux chercher le produit depuis la base de données)
        $product = [
            'id' => $id,
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'quantity' => 1
        ];

        $cart = session()->get('cart', []);

        // Si le produit est déjà dans le panier
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = $product;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produit ajouté au panier');
    }

    // Supprime un article du panier
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Produit supprimé');
    }

    // Valide la commande
    public function validateOrder(Request $request)
    {
        // Logique de validation de commande
        session()->forget('cart');
        return response()->json(['message' => 'Commande validée avec succès']);
    }
}
