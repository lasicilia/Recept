<?php

namespace Database\Seeders;

use App\Models\Salle;
use App\Models\Category;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure categories exist
        if (Category::count() == 0) {
            $this->call(CategorieSeeder::class);
        }

        $categories = Category::all();

        // Image Sources (using provided high-quality links where possible)
        $images = [
            'https://lh3.googleusercontent.com/aida-public/AB6AXuB6ci1zXJ8v7ZAG1myZ7yggaIRVKuUSlTknzMUp59RfBCkYcrhzSchfc_RlHv0HCabRushHBcaYgZnm7sWU7iGl4d6_LAg_FicJ6Otbp2XLpzosEYssPJ5Wl2SmRtEO1xwphO2jyoPlnsIwtn0bAsTovFJ3xQ8Zgr7pDGFHe8yBrpVWygevuDjF4pTF8UEFU1R55UwjGwU-VvQtZb--ZTYk5Ep444NMGmF0KXuNKJ_5gk8H7dSbu0JBcFN5fA2mClO8XhPvdIFEwk8', // Grand Salon
            'https://lh3.googleusercontent.com/aida-public/AB6AXuCsE9UrAh0bDa_JfvbSE2V0qdj5sslAH9WruroGf8o6oytH31nHya8l3gZpm9UJar62SWLptFGT5hbyg5jRWu3ObbI-b2GEv4ZjD8879zBBonyBBAEYy04h6qfxCXaRJY7AOmlZ7PQkF7JCiMIfOrSCRqSXUOsWLMOJF9G1RwQOArC65Nz_dcM3MFtHGS4qz74iidvP7InqKt_8Y_poei_js0zVV0L_6OalERdyPXKdxF9Ms3Jt43Vow1oPnknJC7wdiIYw4_DrMkc',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuAFFBA8UT4Nm90M-mCK4KIvoitbcZVqqYGezlnFmYsC0t8Qqm7ThqEDkguzg2IE9aYJaBrtBqljE3TIQJ9vyVUGuaOfxOoYrHTTZcKSJWHJ1XrR7JezC3YjqC3wDYhBjZ0Yx7VQO5DrB2FhzyPbM4qaM71glwtnPw3HSoivTXw6zUw92N0oPPAcwoQr9tk0Sz63YJTuztNoTjl_LqIDmInbVbd-YVgwsNq1eJWLjNwf14kJqGTn6o5X1leYWiKfT5clGkIIdLgtwVM',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuDN0f61DkZlQooBMKeStoS323EdKu0w6N9zX0rygzNcFXIP44VRtf1TlEPk_nIay_G42MeU6kRvdrMlARgdxl6ZbjnJticuXVCKh0vSum-f-8tmQuf5JzneHRbI2OZs3Tb8yTsXGrtuZL4kCCEpyk6U6Cno2SxlQFjJJHrELKWtbJ9QvXlzRhSCNVZuq7rJbABznaAAkNOWvCJJghvKqn_8aH_x19Bw2qO3ZA-3B50D7AUDJY191aTpgD3hAQ9khZsJ7yvnYtuOK5Q',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuA5mpmzP2rM_CgpNvt6uzCgFsyVJXs3WPrXEAR9mTS6YCz8LVakf8HNyP0abbkMtRxmhaVKRnIwX267QJZoQlrsmNHP-V8Je76sod0OaIdjjML_tiZ16rBOQCtUyp67ej5NhwSvNPAD3n-7ollhhxtwXrhIgJ8lVMxU0I_RVF2BNHmJs3zRlAy6oGZ2ETNJdbwqPQufPYnVqoRG8uyXSs0J3FEeMQrf9lFLNh94qc2xtqe0MPiymokyMjB1PF-Zuaytgxh5sA-vdEQ',
            'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80',
            'https://images.unsplash.com/photo-1559339352-11d035aa65de?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?ixlib=rb-1.2.1&auto=format&fit=crop&w=1352&q=80',
            'https://images.unsplash.com/photo-1560179707-f14e90ef3623?ixlib=rb-1.2.1&auto=format&fit=crop&w=1353&q=80',
        ];

        $salles = [
            [
                'name' => 'Le Grand Salon de Réception - Bliss Palace',
                'description' => "Bienvenue dans votre havre de paix ! Situé dans un quartier calme et sécurisé, ce magnifique appartement F2 allie confort, modernité et élégance pour vous offrir un séjour inoubliable ! Ce logement dispose d'une entrée personnelle, d'un Jardin, d'un salon cosy et d'une chambre élégante & reposante. Profitez d'un lit douillet avec des draps de qualité hôtelière pour des nuits paisibles...",
                'capacity' => 500,
                'price' => 1200.00,
                'address' => '12 Avenue de la République',
                'city' => 'Cotonou',
                'image' => $images[0],
            ],
            [
                'name' => 'Domaine de la Vigne Royale',
                'description' => 'Un domaine viticole authentique offrant un cadre champêtre et élégant pour vos mariages et séminaires. Entouré de vignes centenaires, ce lieu respire la tranquillité. Salles de dégustation disponibles.',
                'capacity' => 150,
                'price' => 850.00,
                'address' => 'Route des Grands Crus',
                'city' => 'Bordeaux',
                'image' => $images[1],
            ],
            [
                'name' => 'Sky-Loft Panoramic View',
                'description' => 'Un loft moderne avec vue panoramique imprenable sur la ville. Idéal pour les soirées cocktails, lancements de produits et événements exclusifs. Design minimaliste et équipements haut de gamme.',
                'capacity' => 80,
                'price' => 600.00,
                'address' => 'Tour Part-Dieu, 32ème étage',
                'city' => 'Lyon',
                'image' => $images[2],
            ],
            [
                'name' => 'Villa Belle Escale Riviera',
                'description' => 'Une villa luxueuse avec piscine à débordement et jardin méditerranéen luxuriant. Parfait pour des réceptions privées, des mariages intimistes ou des vacances de luxe.',
                'capacity' => 50,
                'price' => 2100.00,
                'address' => 'Promenade des Anglais',
                'city' => 'Nice',
                'image' => $images[3],
            ],
            [
                'name' => 'Château de Lumière Historique',
                'description' => 'Un château historique classé pour des mariages de conte de fées. Grands jardins à la française, salles de bal d\'époque et hébergement sur place pour vos invités.',
                'capacity' => 300,
                'price' => 3500.00,
                'address' => 'Vallée des Rois',
                'city' => 'Tours',
                'image' => $images[4],
            ],
            [
                'name' => 'L\'Atelier Industriel Chic',
                'description' => 'Un ancien atelier reconverti en espace événementiel branché. Murs de briques, poutres métalliques et grandes verrières. L\'endroit idéal pour des expositions ou des soirées d\'entreprise décalées.',
                'capacity' => 120,
                'price' => 900.00,
                'address' => 'Quai des Chartrons',
                'city' => 'Bordeaux',
                'image' => $images[5],
            ],
            [
                'name' => 'Péniche sur Seine - Le Mirage',
                'description' => 'Naviguez au cœur de Paris pour une soirée inoubliable sur la Seine. Vue imprenable sur la Tour Eiffel et Notre-Dame. Service traiteur gastronomique inclus.',
                'capacity' => 100,
                'price' => 1500.00,
                'address' => 'Port de la Conférence',
                'city' => 'Paris',
                'image' => $images[6],
            ],
            [
                'name' => 'Jardin Secret du Marais',
                'description' => 'Un jardin caché et privatif au cœur de la ville pour des cocktails intimistes et des cérémonies laïques. Une parenthèse de verdure et de calme absolu.',
                'capacity' => 60,
                'price' => 750.00,
                'address' => 'Rue des Rosiers',
                'city' => 'Paris',
                'image' => $images[7],
            ],
            [
                'name' => 'Salle des Glaces Impériale',
                'description' => 'Une salle de bal époustouflante avec miroirs, dorures et lustres en cristal. Pour les événements qui exigent le summum du raffinement et de l\'élégance.',
                'capacity' => 250,
                'price' => 2800.00,
                'address' => 'Place Royale',
                'city' => 'Versailles',
                'image' => $images[8],
            ],
            [
                'name' => 'Espace Innovation Tech',
                'description' => 'Salle de conférence ultra-moderne avec équipements high-tech, écrans géants et régie intégrée. Idéal pour les présentations stratégiques et les conférences internationales.',
                'capacity' => 300,
                'price' => 2000.00,
                'address' => 'Esplanade de la Défense',
                'city' => 'Paris',
                'image' => $images[9],
            ],
        ];

        foreach ($salles as $index => $salleData) {
            // Assign custom category
            $category = $categories[$index % count($categories)];
            
            // Add availability manually as it's not in the array
            $salleData['availability'] = true;
            
            Salle::create(array_merge($salleData, ['categorie_id' => $category->id]));
        }
    }
}
