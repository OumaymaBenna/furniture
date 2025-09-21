<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $salon = Category::create([
            'name' => 'Salon',
            'slug' => 'salon'
        ]);

        Category::create([
            'name' => 'Canapés',
            'slug' => 'canapes',
            'parent_id' => $salon->id
        ]);

        // Ajoutez d'autres catégories...
    }
}
