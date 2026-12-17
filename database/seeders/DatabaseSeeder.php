<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(CategorySeeder::class);

        // Compte admin de démonstration (à changer avant toute vraie mise en ligne)
        $admin = User::firstOrCreate(
            ['email' => 'admin@tunisianeats.com'],
            ['name' => 'Chef Admin', 'password' => Hash::make('password')]
        );
        $admin->forceFill(['is_admin' => true])->save();

        $cat = Category::pluck('id', 'name');

        $products = [
            ['Couscous Royal', 'Plats Principaux', 24.000, 'Semoule fine, agneau, merguez, poulet et légumes mijotés, sauce harissa à part.'],
            ['Lablabi', 'Plats Principaux', 8.000, 'Soupe de pois chiches à l\'ail et au cumin, pain rassis, œuf, thon et harissa.'],
            ['Ojja Merguez', 'Plats Principaux', 14.500, 'Œufs pochés dans une sauce tomate épicée aux poivrons, avec merguez maison.'],
            ['Kafteji', 'Plats Principaux', 12.000, 'Légumes frits, œuf et épices, servi chaud avec du pain.'],
            ['Brick à l\'œuf', 'Entrées', 6.500, 'Feuille croustillante, œuf coulant, thon et câpres.'],
            ['Salade Mechouia', 'Entrées', 7.000, 'Poivrons et tomates grillés, huile d\'olive, thon et olives.'],
            ['Makroudh', 'Desserts', 4.500, 'Gâteau de semoule fourré aux dattes, frit puis trempé dans le miel.'],
            ['Assida Zgougou', 'Desserts', 9.000, 'Crème de pin d\'Alep parfumée, garnie de noisettes et d\'amandes.'],
            ['Thé à la menthe et pignons', 'Boissons', 5.000, 'Thé vert à la menthe fraîche servi avec des pignons de pin.'],
        ];

        foreach ($products as [$title, $category, $price, $description]) {
            Product::firstOrCreate(
                ['title' => $title],
                ['category_id' => $cat[$category], 'price' => $price, 'description' => $description]
            );
        }
    }
}
