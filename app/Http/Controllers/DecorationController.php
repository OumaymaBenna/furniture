<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DecorationController extends Controller
{
    public function index()
    {
        $produits = [
            [
                'id' => 1,
                'nom' => 'Vase Artisanal en Céramique',
                'description' => 'Vase fait main avec motifs traditionnels tunisiens, parfait pour ajouter une touche d\'élégance.',
                'prix' => 350,
                'image' => 'https://images.unsplash.com/photo-1587049352851-8d4e89133924',
                'badge' => 'Nouveau',
                'note' => 4.5,
                'nb_avis' => 12
            ],
            [
                'id' => 2,
                'nom' => 'Tableau Murale Bois',
                'description' => 'Tableau décoratif en bois sculpté, inspiré de l\'artisanat tunisien.',
                'prix' => 420,
                'image' => 'https://images.unsplash.com/photo-1578301978018-300ebf15db54',
                'badge' => null,
                'note' => 4.2,
                'nb_avis' => 8
            ],
            [
                'id' => 3,
                'nom' => 'Luminaire en Cuivre',
                'description' => 'Lampe artisanale en cuivre repoussé, créant des jeux de lumière uniques.',
                'prix' => 580,
                'image' => 'https://images.unsplash.com/photo-1513506003901-1e6a229e2d15',
                'badge' => 'Best-seller',
                'note' => 4.8,
                'nb_avis' => 23
            ],
            [
                'id' => 4,
                'nom' => 'Plateau en Olive',
                'description' => 'Plateau en bois d\'olivier massif avec finition naturelle.',
                'prix' => 220,
                'image' => 'https://images.unsplash.com/photo-1604977048615-6878df9bd9cc',
                'badge' => null,
                'note' => 4.0,
                'nb_avis' => 5
            ],
            [
                'id' => 5,
                'nom' => 'Set de Bougeoirs',
                'description' => 'Set de 3 bougeoirs en laiton avec motifs géométriques.',
                'prix' => 310,
                'image' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e',
                'badge' => 'Promo',
                'note' => 4.3,
                'nb_avis' => 15
            ],
            [
                'id' => 6,
                'nom' => 'Miroir Mural Sculpté',
                'description' => 'Miroir rond avec cadre en bois sculpté à la main.',
                'prix' => 490,
                'image' => 'https://images.unsplash.com/photo-1583845112203-454c1b1a1c2a',
                'badge' => null,
                'note' => 4.6,
                'nb_avis' => 18
            ]
        ];

        return view('decoration', [
            'produits' => $produits,
            'titrePage' => 'Décoration Intérieure',
            'descriptionPage' => 'Embellissez votre intérieur avec nos pièces décoratives artisanales tunisiennes'
        ]);
    }
}