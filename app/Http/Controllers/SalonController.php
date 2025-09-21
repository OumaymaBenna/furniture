<?php

namespace App\Http\Controllers;

use App\Models\Salon; // Modèle Salon
use App\Models\Category; // Modèle Category
use App\Models\Service; // Modèle Service

class SalonController extends Controller
{
    public function index()
    {
        // Récupérer les éléments en vedette
        $featuredItems = Salon::where('is_featured', true)->limit(4)->get();

        // Récupérer toutes les catégories
        $categories = Category::all();

        // Passer les données à la vue 'salon.home'
         return view('salon');
    }

    public function show($id)
    {
        // Récupérer un élément Salon spécifique
        $salonItem = Salon::findOrFail($id);

        // Récupérer des éléments similaires en fonction de la catégorie
        $relatedItems = Salon::where('category_id', $salonItem->category_id)
                             ->where('id', '!=', $salonItem->id)
                             ->limit(4)
                             ->get();

        // Passer les données à la vue 'salon.show'
        return view('salon.show', [
            'item' => $salonItem,
            'relatedItems' => $relatedItems
        ]);
    }

    public function byCategory($categoryId)
    {
        // Trouver la catégorie par son ID
        $category = Category::findOrFail($categoryId);

        // Récupérer les éléments de cette catégorie
        $items = Salon::where('category_id', $categoryId)->get();

        // Passer les données à la vue 'salon.category'
        return view('salon.category', [
            'items' => $items,
            'category' => $category
        ]);
    }

    public function services()
    {
        // Récupérer les services de type 'service' pour un salon
        $services = Salon::where('type', 'service')->get();

        // Passer les services à la vue 'salon.services'
        return view('salon.services', compact('services'));
    }
    
}
