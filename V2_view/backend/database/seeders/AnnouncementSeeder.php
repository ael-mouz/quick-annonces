<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\City;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    private const PHOTO_HOST = 'https://images.unsplash.com/';

    /** Free Unsplash photos (Unsplash License), keyed by a short name. */
    private const PHOTOS = [
        'apt1' => '1502672260266-1c1ef2d93688',
        'apt2' => '1522708323590-d24dbb6b0267',
        'apt3' => '1560448204-e02f11c3d0e2',
        'apt4' => '1493809842364-78817add7ffb',
        'apt5' => '1484154218962-a197022b5858',
        'house1' => '1564013799919-ab600027ffc6',
        'house2' => '1600596542815-ffad4c1539a9',
        'house3' => '1613490493576-7fde63acd811',
        'house4' => '1580587771525-78b9dba3b914',
        'bedroom' => '1591088398332-8a7791972843',
        'land' => '1500382017468-9049fed747ef',
        'office1' => '1497366216548-37526070297c',
        'office2' => '1497366811353-6870744d04b2',
        'iphone1' => '1592750475338-74b7b21085ab',
        'iphone2' => '1511707171634-5f897ff02aa9',
        'iphone3' => '1510557880182-3d4d3cba35a5',
        'android' => '1598327105666-5b89351aff97',
        'laptop1' => '1496181133206-80ce9b88a853',
        'laptop2' => '1517336714731-489689fd1ca8',
        'laptop3' => '1588872657578-7efd1f1555ed',
        'laptop4' => '1525547719571-a2d4ac8945e2',
        'ps5a' => '1606813907291-d86efa9b94db',
        'ps5b' => '1607853202273-797f1c22a38e',
        'ps4' => '1486401899868-0e435ed85128',
        'tablet1' => '1544244015-0df4b3ffc6b0',
        'tablet2' => '1561154464-82e9adf32764',
        'tv' => '1593359677879-a4bb92f829d1',
        'camera1' => '1516035069371-29a1b244cc32',
        'camera2' => '1502920917128-1aa500764cbd',
        'headphones' => '1505740420928-5e560c06d30e',
        'sofa1' => '1555041469-a586c61ea9bc',
        'armchair' => '1586023492125-27b2c045efd7',
        'chair' => '1567538096630-e0c55bd6374c',
        'table' => '1533090481720-856c6e3c1fdc',
        'fridge' => '1571175443880-49e1d25b2bc5',
        'washer' => '1626806787461-102c1bfaaea1',
        'car1' => '1494976388531-d1058494cdd8',
        'car2' => '1503376780353-7e6692767b70',
        'car3' => '1552519507-da3b142c6e3d',
        'car4' => '1549317661-bd32c8ce0db2',
        'moto1' => '1558981806-ec527fa84c39',
        'moto2' => '1568772585407-9361f9bf3a87',
        'bike1' => '1571068316344-75bc76f77890',
        'bike2' => '1485965120184-e220f721d03e',
        'team' => '1522071820081-009f0129c71c',
        'code' => '1498050108023-c5249f4df085',
        'school' => '1503676260728-1c00da094a0b',
        'math' => '1509228468518-180dd4864904',
        'jacket1' => '1551028719-00167b16eac5',
        'jacket2' => '1520975954732-35dd22299614',
        'sneakers1' => '1542291026-7eec264c27ff',
        'sneakers2' => '1549298916-b41d501d3772',
        'bag1' => '1548036328-c9fa89d128fa',
        'bag2' => '1584917865442-de89df76afd3',
        'watch1' => '1523275335684-37898b6baf30',
        'watch2' => '1524592094714-0f0654e20314',
        'guitar' => '1510915361894-db8b60106cb1',
        'books' => '1512820790803-83ca734da794',
    ];

    public function run(): void
    {
        // Already filled with the demo set: leave ads people edited or deleted alone.
        if (Announcement::where('picture_1', 'like', self::PHOTO_HOST . '%')->exists()) {
            $this->command?->info('Demo announcements already present, skipping.');

            return;
        }

        // The first seed used a placeholder picture: replace those demo ads.
        Announcement::where('picture_1', 'placeholder.png')->delete();

        $users = User::pluck('id', 'username');
        $ads = $this->ads();
        $total = count($ads);

        foreach ($ads as $i => [$seller, $subCat, $cityName, $title, $description, $price, $photos, $validated]) {
            $owner = User::find($users[$seller] ?? $users['user']);
            $category = $this->category($subCat);
            $city = City::where('name', $cityName)->first() ?? City::first();

            if (!$owner || !$category || !$city) {
                continue;
            }

            // Spread the dates so the newest ads mix every category.
            $slot = ($i * 17) % $total;
            $date = now()->subHours($slot * 19 + ($i % 5) * 3 + 1);
            $pictures = [];
            foreach (array_values($photos) as $n => $key) {
                $pictures['picture_' . ($n + 1)] = $this->photo($key);
            }

            $announcement = Announcement::firstOrNew(['title' => $title]);
            $announcement->forceFill(array_merge([
                'user_id' => $owner->id,
                'username' => $owner->username,
                'email' => $owner->email,
                'phone' => $owner->phone,
                'category' => $category->id,
                'city' => $city->id,
                'title' => $title,
                'description' => $description,
                'price' => $price,
                'picture_1' => null,
                'picture_2' => null,
                'picture_3' => null,
                'picture_4' => null,
                'picture_5' => null,
                'is_validated' => $validated,
                'created_at' => $date,
                'updated_at' => $date,
            ], $pictures))->save();
        }
    }

    private function photo(string $key): string
    {
        return self::PHOTO_HOST . 'photo-' . self::PHOTOS[$key] . '?w=1200&q=80&auto=format&fit=crop';
    }

    private function category(string $subCat): ?Category
    {
        // "Autres" exists in every group, so it is written "group:Autres".
        if (str_contains($subCat, ':')) {
            [$group, $name] = explode(':', $subCat, 2);

            return Category::where('cat', $group)->where('sub_cat', $name)->first();
        }

        return Category::where('sub_cat', $subCat)->first();
    }

    /**
     * [seller, sub category, city, title, description, price (DH), photos, published]
     */
    private function ads(): array
    {
        return [
            // Immobilier
            ['yassine.benali', 'Appartements', 'Casablanca', 'Appartement 3 pièces à Maârif',
                "Bel appartement lumineux de 95 m² au 4e étage avec ascenseur.\n2 chambres, salon, cuisine équipée, 2 salles de bain. Proche du tramway et des commerces.",
                950000, ['apt3', 'apt5', 'bedroom'], true],
            ['salma.idrissi', 'Appartements', 'Rabat', 'Appartement meublé à louer à Agdal',
                "Appartement de 80 m² entièrement meublé, quartier calme, à 5 minutes de l'avenue de France.\nLoyer charges comprises, disponible immédiatement.",
                7500, ['apt1', 'apt4'], true],
            ['admin', 'Maisons', 'Marrakech', 'Villa avec piscine à la Palmeraie',
                "Villa de 4 chambres sur un terrain de 1 200 m², jardin arboré et piscine privée.\nIdéale pour les familles. Location au mois ou à l'année.",
                15000, ['house1', 'house3', 'apt2'], true],
            ['omar.elfassi', 'Maisons', 'Agadir', 'Maison moderne vue sur mer',
                "Maison contemporaine de 220 m², 3 chambres, grande terrasse et piscine.\nÀ 10 minutes de la plage, quartier résidentiel sécurisé.",
                2350000, ['house4', 'house2'], true],
            ['karim.amrani', 'Terrains', 'Meknes', 'Terrain agricole de 2 hectares',
                "Terrain plat avec puits et accès goudronné, titre foncier.\nConvient pour olivier ou culture maraîchère.",
                600000, ['land'], true],
            ['nadia.tazi', 'Bureaux et locaux commerciaux', 'Casablanca', 'Plateau de bureaux 150 m² à Sidi Maârouf',
                "Plateau open space climatisé avec 2 salles de réunion et kitchenette.\nParking en sous-sol, fibre optique, gardiennage 24h/24.",
                18000, ['office2', 'office1'], true],
            ['imane.berrada', 'Locations de vacances', 'Tangier', 'Studio vue mer pour les vacances',
                "Studio cosy pour 2 personnes, wifi, climatisation et balcon vue mer.\nLocation à la nuitée ou à la semaine.",
                450, ['bedroom', 'apt4'], true],
            ['user', 'Colocations', 'Rabat', 'Chambre en colocation près de l\'université',
                "Chambre meublée dans un appartement partagé avec 2 étudiants.\nCuisine et salon communs, internet inclus.",
                1800, ['apt1'], false],

            // Multimédia
            ['user', 'Téléphones', 'Rabat', 'iPhone 13 128 Go comme neuf',
                "Très bon état, batterie à 91 %, aucune rayure.\nVendu avec boîte d'origine et chargeur.",
                5200, ['iphone3', 'iphone2'], true],
            ['omar.elfassi', 'Téléphones', 'Fes', 'iPhone 11 Pro 256 Go gris sidéral',
                "Téléphone fonctionnel à 100 %, Face ID OK, petit éclat sur la coque arrière.",
                3600, ['iphone1'], true],
            ['salma.idrissi', 'Téléphones', 'Kenitra', 'Smartphone Android 6,5" 128 Go',
                "Double SIM, très bon appareil photo, acheté il y a 8 mois. Sous garantie.",
                1900, ['android'], true],
            ['yassine.benali', 'Ordinateurs', 'Fes', 'PC portable Lenovo 14" Core i5',
                "Core i5, 16 Go de RAM, SSD 512 Go. Parfait pour les études et le travail.\nBatterie tient 6 heures.",
                4300, ['laptop3'], true],
            ['karim.amrani', 'Ordinateurs', 'Casablanca', 'MacBook Pro 13" M1 2020',
                "8 Go / 256 Go, 112 cycles de batterie. Livré avec chargeur et housse.",
                8500, ['laptop1', 'laptop4'], true],
            ['nadia.tazi', 'Ordinateurs', 'Marrakech', 'MacBook Air 13" pour étudiant',
                "Idéal pour la bureautique et internet, clavier rétroéclairé, très léger.",
                5400, ['laptop2'], true],
            ['user', 'Jeux vidéo et consoles', 'Tangier', 'PlayStation 5 + 2 manettes',
                "Console en parfait état avec deux manettes DualSense et trois jeux.",
                4800, ['ps5a', 'ps5b'], true],
            ['imane.berrada', 'Jeux vidéo et consoles', 'Oujda', 'PS4 Slim 500 Go blanche',
                "Console révisée, une manette et 5 jeux inclus (FIFA, GTA V...).",
                1700, ['ps4'], true],
            ['admin', 'Tablettes', 'Marrakech', 'iPad Air 4e génération 64 Go',
                "Avec étui et stylet, écran sans rayure, batterie en excellent état.",
                3900, ['tablet1'], true],
            ['salma.idrissi', 'Tablettes', 'Rabat', 'Tablette 10" idéale pour les enfants',
                "Tablette avec contrôle parental, coque de protection incluse.",
                900, ['tablet2'], false],
            ['omar.elfassi', 'TV et vidéo', 'Agadir', 'Smart TV 55" 4K',
                "Netflix, YouTube et Wi-Fi intégrés. Télécommande et pied d'origine.",
                3800, ['tv'], true],
            ['yassine.benali', 'Appareils photo et caméras', 'Casablanca', 'Appareil photo reflex Canon + objectif 18-55',
                "Moins de 5 000 déclenchements, sac et carte mémoire 64 Go offerts.",
                3200, ['camera2', 'camera1'], true],
            ['nadia.tazi', 'Audio et vidéo', 'Rabat', 'Casque Bluetooth à réduction de bruit',
                "Autonomie de 30 heures, très confortable, vendu avec son étui.",
                850, ['headphones'], true],

            // Maison
            ['imane.berrada', 'Meubles', 'Agadir', 'Canapé 3 places en velours vert',
                "Canapé moderne en très bon état, pieds en bois massif. Non fumeur, sans animaux.",
                3500, ['sofa1'], true],
            ['karim.amrani', 'Meubles', 'Casablanca', 'Fauteuil design jaune moutarde',
                "Fauteuil scandinave confortable, tissu sans tache.",
                900, ['armchair'], true],
            ['salma.idrissi', 'Meubles', 'Tetouan', 'Table ronde et deux chaises',
                "Ensemble idéal pour une petite cuisine ou un balcon. Bois et pieds en hêtre.",
                750, ['table'], true],
            ['user', 'Décoration', 'Fes', 'Fauteuil capitonné blanc',
                "Fauteuil de style classique, parfait pour une chambre ou un coin lecture.",
                1200, ['chair'], true],
            ['nadia.tazi', 'Electroménager', 'Meknes', 'Réfrigérateur rétro vert d\'eau',
                "Réfrigérateur 250 L au style vintage, classe A+, utilisé un an.",
                3500, ['fridge'], true],
            ['omar.elfassi', 'Electroménager', 'Kenitra', 'Machine à laver 8 kg',
                "Lave-linge frontal 1 400 tours, programmes rapides, très peu utilisée.",
                2600, ['washer'], true],

            // Véhicules
            ['karim.amrani', 'Voitures', 'Casablanca', 'Ford Mustang GT 2018',
                "V8 5.0, boîte automatique, 62 000 km. Entretien chez le concessionnaire, dédouanée.",
                520000, ['car1'], true],
            ['yassine.benali', 'Voitures', 'Rabat', 'Porsche 911 Carrera noire',
                "Voiture de collection en état irréprochable, carnet complet. Visible sur rendez-vous.",
                1150000, ['car2'], true],
            ['admin', 'Voitures', 'Marrakech', 'Chevrolet Camaro bleue',
                "Coupé sportif, intérieur cuir, caméra de recul. 74 000 km.",
                330000, ['car3'], true],
            ['imane.berrada', 'Voitures', 'Tangier', 'Fiat 500 bleu ciel',
                "Citadine économique, première main, 48 000 km. Idéale en ville.",
                98000, ['car4'], true],
            ['omar.elfassi', 'Motos', 'Agadir', 'Moto sportive rouge 650 cc',
                "Moto entretenue, pneus neufs, papiers en règle. Casque offert.",
                62000, ['moto2'], true],
            ['karim.amrani', 'Motos', 'Fes', 'Moto custom 900 cc',
                "Parfaite pour les longs trajets, sacoches en cuir incluses.",
                75000, ['moto1'], true],
            ['salma.idrissi', 'vehicules:Autres', 'Rabat', 'Vélo de ville vintage',
                "Vélo single speed léger, selle en cuir, idéal pour la ville.",
                1400, ['bike1', 'bike2'], true],

            // Emploi & services
            ['nadia.tazi', 'Offres d\'emploi', 'Casablanca', 'Développeur web junior Laravel / React',
                "Agence digitale recrute un développeur web junior (Laravel, React).\nCDI, télétravail partiel. Envoyez votre CV par email.",
                7000, ['code', 'team'], true],
            ['admin', 'Offres d\'emploi', 'Rabat', 'Chef de projet digital',
                "Vous piloterez des projets web pour nos clients. 3 ans d'expérience minimum.",
                14000, ['team'], true],
            ['yassine.benali', 'Cours', 'Oujda', 'Cours de mathématiques à domicile',
                "Professeur expérimenté, tous niveaux du collège au bac.\nPrix par séance de 1 h 30.",
                150, ['math'], true],
            ['imane.berrada', 'Cours', 'Meknes', 'Soutien scolaire primaire',
                "Aide aux devoirs et soutien en français et en arabe, petits groupes.",
                100, ['school'], true],
            ['user', 'Services', 'Fes', 'Cours de guitare pour débutants',
                "Apprenez vos premiers morceaux en quelques semaines. Guitare fournie pendant les cours.",
                200, ['guitar'], true],

            // Objets personnels
            ['user', 'Vêtements', 'Tetouan', 'Veste en cuir homme taille L',
                "Veste en cuir véritable, portée deux fois.",
                600, ['jacket1'], true],
            ['karim.amrani', 'Vêtements', 'Casablanca', 'Blouson cuir noir style biker',
                "Taille M, cuir souple, fermetures éclair en métal.",
                750, ['jacket2'], true],
            ['omar.elfassi', 'Chaussures', 'Marrakech', 'Baskets Nike rouges pointure 42',
                "Portées 3 fois, comme neuves, avec boîte d'origine.",
                550, ['sneakers1'], true],
            ['salma.idrissi', 'Chaussures', 'Rabat', 'Baskets camel en cuir pointure 41',
                "Très confortables, semelle en excellent état.",
                480, ['sneakers2'], true],
            ['imane.berrada', 'Sacs et accessoires', 'Casablanca', 'Sac à main matelassé noir',
                "Sac bandoulière avec chaîne dorée, état neuf.",
                1100, ['bag1'], true],
            ['nadia.tazi', 'Sacs et accessoires', 'Agadir', 'Sac à main en cuir rouge',
                "Sac neuf, jamais utilisé, avec étiquette.",
                450, ['bag2'], false],
            ['yassine.benali', 'Bijoux', 'Kenitra', 'Montre classique bracelet cuir',
                "Montre à quartz, cadran blanc, bracelet cuir marron neuf.",
                650, ['watch2'], true],
            ['admin', 'Bijoux', 'Rabat', 'Montre connectée blanche',
                "Suivi d'activité, notifications et cardio. Chargeur inclus.",
                900, ['watch1'], true],
            ['user', 'objects personnels:Autres', 'Oujda', 'Lot de livres business et développement personnel',
                "Une dizaine de livres en très bon état, vendus ensemble.",
                300, ['books'], true],
        ];
    }
}
