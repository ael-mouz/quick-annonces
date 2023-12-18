<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\City;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $member = User::where('username', 'user')->first();
        $admin = User::where('username', 'admin')->first();

        $ads = [
            ['Appartements', 'Casablanca', 'Appartement 3 pièces à Maârif', 'Bel appartement lumineux de 95 m², 2 chambres, salon, cuisine équipée, proche du tramway.', 950000, true],
            ['Maisons', 'Marrakech', 'Villa avec piscine à louer', 'Villa de 4 chambres avec jardin et piscine, idéale pour les familles. Disponible au mois.', 15000, true],
            ['Téléphones', 'Rabat', 'iPhone 13 128 Go comme neuf', 'Très bon état, batterie 91 %, vendu avec boîte et chargeur.', 5200, true],
            ['Ordinateurs', 'Fes', 'PC portable Lenovo ThinkPad', 'Core i5, 16 Go RAM, SSD 512 Go. Parfait pour les études et le travail.', 4300, true],
            ['Jeux vidéo et consoles', 'Tangier', 'PlayStation 5 + 2 manettes', 'Console en parfait état avec deux manettes et trois jeux.', 4800, true],
            ['Meubles', 'Agadir', 'Salon marocain complet', 'Salon traditionnel 6 places, tissu neuf, table incluse.', 7000, true],
            ['Electroménager', 'Meknes', 'Réfrigérateur Samsung No Frost', 'Réfrigérateur 400 L, classe A+, utilisé un an.', 3500, true],
            ['Voitures', 'Casablanca', 'Dacia Logan 2019 diesel', '85 000 km, première main, carnet d\'entretien complet.', 98000, true],
            ['Motos', 'Kenitra', 'Scooter Yamaha 125', 'Scooter fiable, entretien récent, papiers en règle.', 14000, true],
            ['Offres d\'emploi', 'Rabat', 'Développeur web junior (Laravel)', 'Agence digitale recrute un développeur Laravel / React. Stage possible.', 6000, true],
            ['Cours', 'Oujda', 'Cours de mathématiques à domicile', 'Professeur expérimenté, tous niveaux du collège au bac.', 150, true],
            ['Vêtements', 'Tetouan', 'Veste en cuir homme taille L', 'Veste en cuir véritable, portée deux fois.', 600, true],
            ['Sacs et accessoires', 'Casablanca', 'Sac à main en cuir', 'Sac neuf, couleur camel, jamais utilisé.', 450, false],
            ['Tablettes', 'Marrakech', 'iPad Air 4e génération', 'Avec étui et stylet, écran sans rayure.', 3900, false],
        ];

        foreach ($ads as $i => [$subCat, $cityName, $title, $description, $price, $validated]) {
            $owner = $i % 3 === 0 ? $admin : $member;
            $category = Category::where('sub_cat', $subCat)->first() ?? Category::first();
            $city = City::where('name', $cityName)->first() ?? City::first();

            Announcement::forceCreate([
                'user_id' => $owner->id,
                'username' => $owner->username,
                'email' => $owner->email,
                'phone' => $owner->phone,
                'category' => $category->id,
                'city' => $city->id,
                'title' => $title,
                'description' => $description,
                'price' => $price,
                'picture_1' => 'placeholder.png',
                'is_validated' => $validated,
                'created_at' => now()->subDays(count($ads) - $i),
                'updated_at' => now()->subDays(count($ads) - $i),
            ]);
        }
    }
}
