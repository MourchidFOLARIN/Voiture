<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Brand;
use App\Models\Car;
use App\Models\Review;
use App\Models\BlogPost;
use App\Models\ContactRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::create([
            'name' => 'Concessionnaire Admin',
            'email' => 'admin@vspmarket.com',
            'email_verified_at' => now(),
            'password' => Hash::make('adminpassword'),
            'role' => 'admin',
            'remember_token' => Str::random(10),
        ]);

        $client = User::create([
            'name' => 'Jean Client',
            'email' => 'client@vspmarket.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'client',
            'remember_token' => Str::random(10),
        ]);

        // 2. Seed Brands
        $aixam = Brand::create(['name' => 'Aixam', 'slug' => 'aixam']);
        $ligier = Brand::create(['name' => 'Ligier', 'slug' => 'ligier']);
        $chatenet = Brand::create(['name' => 'Chatenet', 'slug' => 'chatenet']);
        $citroen = Brand::create(['name' => 'Citroën', 'slug' => 'citroen']);

        // 3. Seed Cars
        $carsData = [
            [
                'brand_id' => $aixam->id,
                'model' => 'City Emotion',
                'slug' => 'aixam-city-emotion',
                'year' => 2026,
                'price' => 14990.00,
                'promo_price' => null,
                'condition' => 'neuf',
                'mileage' => 0,
                'fuel_type' => 'diesel',
                'transmission' => 'automatique',
                'power' => 6,
                'description' => 'Laixam City Emotion est la référence incontournable des voitures sans permis. Avec son design dynamique, son insonorisation de pointe et sa technologie embarquée de dernière génération, elle offre un confort de conduite exceptionnel en milieu urbain et péri-urbain.',
                'features' => [
                    'Caméra de recul',
                    'Tablette tactile tactile 7" avec Apple CarPlay et Android Auto',
                    'Jantes alu 15" noir diamanté',
                    'Aide au stationnement arrière',
                    'Fermeture centralisée à distance',
                    'Vitres électriques',
                    'Bluetooth et prise USB',
                    'Feux de jour à LED'
                ],
                'specs' => [
                    'Places' => '2 places',
                    'Moteur' => 'Kubota Diesel 479 cm3',
                    'Consommation' => '3.1 L / 100 km',
                    'Autonomie' => 'Plus de 500 km',
                    'Longueur' => '2.76 m',
                    'Volume coffre' => '700 L',
                    'Garantie' => '2 ans constructeur'
                ],
                'main_image' => 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=800'
                ],
                'is_featured' => true,
                'stock_count' => 3,
            ],
            [
                'brand_id' => $ligier,
                'brand_id' => $ligier->id,
                'model' => 'JS50 Sport Ultimate',
                'slug' => 'ligier-js50-sport-ultimate',
                'year' => 2026,
                'price' => 15490.00,
                'promo_price' => 14490.00,
                'condition' => 'neuf',
                'mileage' => 0,
                'fuel_type' => 'diesel',
                'transmission' => 'automatique',
                'power' => 6,
                'description' => 'Un style ultra sportif sans aucun compromis. Le Ligier JS50 Sport Ultimate redéfinit les codes du sans permis avec ses lignes agressives, son système audio Pioneer Premium d’exception avec caisson de basses et son moteur DCI performant et silencieux.',
                'features' => [
                    'Moteur DCI avec climatisation intégrée',
                    'Système Hi-Fi Pioneer Premium 6 HP + Caisson de basses',
                    'Double sortie d’échappement chromée',
                    'Sièges sport en simili-cuir surpiqué',
                    'Jantes alliage 16" noir mat',
                    'Grand écran tactile 10" avec caméra de recul',
                    'Direction assistée exclusive Ligier',
                    'CarPlay et Android Auto'
                ],
                'specs' => [
                    'Places' => '2 places',
                    'Moteur' => 'Lombardini DCI Revolution 480 cm3',
                    'Consommation' => '3.6 L / 100 km',
                    'Autonomie' => '480 km',
                    'Longueur' => '2.82 m',
                    'Volume coffre' => '650 L',
                    'Garantie' => '2 ans constructeur'
                ],
                'main_image' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1542282088-fe8426682b8f?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&q=80&w=800'
                ],
                'is_featured' => true,
                'stock_count' => 2,
            ],
            [
                'brand_id' => $chatenet->id,
                'model' => 'CH46 Spring',
                'slug' => 'chatenet-ch46-spring',
                'year' => 2026,
                'price' => 16290.00,
                'promo_price' => null,
                'condition' => 'neuf',
                'mileage' => 0,
                'fuel_type' => 'diesel',
                'transmission' => 'automatique',
                'power' => 6,
                'description' => 'Découvrez le raffinement à la française avec la Chatenet CH46. Son profil dynamique et élégant de mini-coupé berline saura séduire les conducteurs à la recherche dun véhicule distinctif et luxueusement fini. Sa tenue de route exemplaire en fait le haut de gamme par excellence.',
                'features' => [
                    'Radar et caméra de recul',
                    'Intérieur ambiance Carbone',
                    'Jantes aluminium 15" diamantées',
                    'Autoradio tactile Alpine avec Bluetooth',
                    'Rétroviseurs électriques et dégivrants',
                    'Vitres électriques teintées',
                    'Direction assistée',
                    'Phares antibrouillard à LED'
                ],
                'specs' => [
                    'Places' => '2 places',
                    'Moteur' => 'Lombardini Kohler 480 DCI',
                    'Consommation' => '3.0 L / 100 km',
                    'Autonomie' => '520 km',
                    'Longueur' => '2.97 m',
                    'Volume coffre' => '800 L',
                    'Garantie' => '2 ans constructeur'
                ],
                'main_image' => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1525609004556-c46c7d6cf0a3?auto=format&fit=crop&q=80&w=800'
                ],
                'is_featured' => false,
                'stock_count' => 1,
            ],
            [
                'brand_id' => $citroen->id,
                'model' => 'Ami Tonic',
                'slug' => 'citroen-ami-tonic',
                'year' => 2026,
                'price' => 8990.00,
                'promo_price' => null,
                'condition' => 'neuf',
                'mileage' => 0,
                'fuel_type' => 'electrique',
                'transmission' => 'automatique',
                'power' => 8,
                'description' => 'Citroën Ami est la solution de mobilité 100% électrique, ultra-accessible, compacte et protectrice. Conçue pour la ville, elle se conduit dès 14 ans sans permis de conduire et offre une expérience ludique et éco-responsable avec sa recharge ultra-simple sur une simple prise secteur 220V.',
                'features' => [
                    'Propulsion 100% électrique',
                    'Toit vitré panoramique',
                    'Chauffage et ventilation de cabine',
                    'Câble de recharge intégré (3h sur prise standard)',
                    'Application mobile My Ami Play',
                    'Support smartphone et connectivité Bluetooth',
                    'Bac de rangement de tableau de bord personnalisé',
                    'Jantes avec enjoliveurs Tonic jaunes'
                ],
                'specs' => [
                    'Places' => '2 places',
                    'Moteur' => 'Électrique 6 kW',
                    'Batterie' => 'Lithium-Ion 5.5 kWh',
                    'Autonomie' => '75 km réels',
                    'Temps de charge' => '3 heures',
                    'Longueur' => '2.41 m',
                    'Poids' => '485 kg',
                    'Garantie' => '2 ans constructeur'
                ],
                'main_image' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&q=80&w=800'
                ],
                'is_featured' => true,
                'stock_count' => 5,
            ],
            [
                'brand_id' => $aixam->id,
                'model' => 'Coupe Evo (Occasion)',
                'slug' => 'aixam-coupe-evo-occasion',
                'year' => 2022,
                'price' => 10990.00,
                'promo_price' => 9990.00,
                'condition' => 'occasion',
                'mileage' => 12500,
                'fuel_type' => 'diesel',
                'transmission' => 'automatique',
                'power' => 6,
                'description' => 'Ce superbe Aixam Coupe Evo de 2022 en état exceptionnel affiche seulement 12 500 km certifiés. Entièrement révisé dans nos ateliers avec historique dentretien limpide, ce coupé offre une ligne sportive et un grand coffre très logeable. Idéal jeune conducteur ou trajet quotidien.',
                'features' => [
                    'Tablette tactile Alpine 6.2"',
                    'Caméra et radar de recul',
                    'Jantes aluminium 15" noires',
                    'Fermeture centralisée',
                    'Vitres électriques',
                    'Roue de secours dorigine',
                    'Double des clés',
                    'Non-fumeur'
                ],
                'specs' => [
                    'Places' => '2 places',
                    'Moteur' => 'Kubota Diesel 479 cm3',
                    'Kilométrage' => '12 500 km',
                    'Année' => '2022',
                    'Autonomie' => '500 km',
                    'Volume coffre' => '800 L',
                    'Garantie' => '12 mois concession'
                ],
                'main_image' => 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?auto=format&fit=crop&q=80&w=800'
                ],
                'is_featured' => false,
                'stock_count' => 1,
            ],
            [
                'brand_id' => $ligier->id,
                'model' => 'JS60 SUV Extreme (Occasion)',
                'slug' => 'ligier-js60-suv-extreme-occasion',
                'year' => 2023,
                'price' => 13990.00,
                'promo_price' => 12900.00,
                'condition' => 'occasion',
                'mileage' => 7800,
                'fuel_type' => 'diesel',
                'transmission' => 'automatique',
                'power' => 6,
                'description' => 'Le Ligier JS60 SUV redéfinit les proportions du véhicule sans permis avec sa silhouette haute de baroudeur urbain. Ce modèle Extreme de 2023 en motorisation DCI de dernière génération dispose dune direction assistée et dune climatisation. Très faible kilométrage, garanti sans aucun frais à prévoir.',
                'features' => [
                    'Climatisation cabine performante',
                    'Direction assistée exclusive',
                    'Kit SUV avec protections de carrosserie',
                    'Projecteurs full LED de nuit',
                    'Intérieur luxe cuir et carbone',
                    'Écran tactile 10" avec Apple CarPlay',
                    'Jantes alu 16" diamantées noires',
                    'Caméra de recul haute définition'
                ],
                'specs' => [
                    'Places' => '2 places',
                    'Moteur' => 'Lombardini DCI 480 cm3',
                    'Kilométrage' => '7 800 km',
                    'Année' => '2023',
                    'Consommation' => '3.6 L / 100 km',
                    'Garantie' => '18 mois concessionnaire'
                ],
                'main_image' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&q=80&w=800'
                ],
                'is_featured' => false,
                'stock_count' => 1,
            ]
        ];

        foreach ($carsData as $c) {
            Car::create($c);
        }

        // 4. Seed Reviews
        $carAixam = Car::where('slug', 'aixam-city-emotion')->first();
        $carLigier = Car::where('slug', 'ligier-js50-sport-ultimate')->first();
        $carAmi = Car::where('slug', 'citroen-ami-tonic')->first();

        Review::create([
            'car_id' => $carAixam->id,
            'user_id' => $client->id,
            'rating' => 5,
            'comment' => 'Je suis absolument ravi de mon Aixam City ! Elle est très maniable en ville et la caméra de recul est hyper pratique. Très bon service de livraison à domicile par VSP Market !',
            'is_approved' => true,
        ]);

        Review::create([
            'car_id' => $carLigier->id,
            'user_id' => $client->id,
            'rating' => 5,
            'comment' => 'Le son Pioneer dans la JS50 Sport est juste incroyable. Niveau look, elle en jette, on dirait une vraie petite sportive. Moteur DCI silencieux.',
            'is_approved' => true,
        ]);

        Review::create([
            'car_id' => $carAmi->id,
            'user_id' => $client->id,
            'rating' => 4,
            'comment' => 'Une autonomie de 75km parfaite pour aller au lycée et faire mes petits trajets quotidiens. Recharge super facile dans le garage sur prise standard. Design super sympa et original !',
            'is_approved' => true,
        ]);

        // 5. Seed Blog Posts
        BlogPost::create([
            'title' => 'Réglementation 2026 : Tout savoir sur la conduite dès 14 ans',
            'slug' => 'reglementation-conduite-voiture-sans-permis-14-ans',
            'content' => 'Depuis plusieurs années, la législation française permet de conduire un quadricycle léger à moteur (voiture sans permis de catégorie L6e) dès l’âge de 14 ans. Pour cela, il est obligatoire d’obtenir le permis AM (anciennement BSR), qui comporte une formation pratique en auto-école de 8 heures au total. Cette réglementation offre une liberté de déplacement inédite pour les lycéens, tout en leur garantissant un niveau de sécurité et de protection bien supérieur à celui d’un scooter de 50 cm3. Dans cet article, nous passons en revue les conditions d’examen du permis AM, le déroulement de la formation, et pourquoi choisir une voiturette s’avère être la meilleure alternative de mobilité sécurisante pour vos enfants.',
            'image' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&q=80&w=800',
            'meta_title' => 'Conduire une Voiture Sans Permis dès 14 Ans : Permis AM',
            'meta_description' => 'Découvrez toutes les règles de conduite, la formation pratique BSR/permis AM et la législation 2026 pour les mineurs en voiture sans permis dès 14 ans.'
        ]);

        BlogPost::create([
            'title' => 'Électrique vs Diesel : Quelle motorisation choisir en 2026 ?',
            'slug' => 'comparatif-moteur-sans-permis-electrique-vs-diesel',
            'content' => 'Le marché de la voiture sans permis connaît une véritable révolution technologique. Alors que les moteurs diesel (notamment les blocs fiables Kubota et Lombardini DCI) dominaient largement le marché en raison de leur autonomie gigantesque (+500 km) et de leur sobriété, les motorisations 100% électriques (comme sur la Citroën Ami ou l’Aixam e-City) séduisent de plus en plus de citadins. L’électrique offre un silence de fonctionnement magique, un couple immédiat et des coûts d’utilisation dérisoires, mais son autonomie est souvent limitée à 70-90 km. Le diesel reste le roi incontesté pour les trajets routiers péri-urbains réguliers. Notre guide complet compare les coûts d’achat, d’assurance, d’entretien et la valeur de revente pour vous aider à faire le meilleur choix selon vos besoins !',
            'image' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&q=80&w=800',
            'meta_title' => 'Choisir sa VSP : Moteur Diesel ou Électrique ? Le comparatif',
            'meta_description' => 'Guide comparatif complet entre les voitures sans permis diesel et électriques. Autonomie, coût dentretien, recharge et agrément de conduite.'
        ]);

        // 6. Seed Contact/Test Drive Requests
        ContactRequest::create([
            'name' => 'Marc Dupont',
            'email' => 'marc.dupont@gmail.com',
            'phone' => '0612345678',
            'subject' => 'Demande d’essai - Ligier JS50',
            'message' => 'Bonjour, je souhaiterais réserver un essai de la Ligier JS50 Sport Ultimate neuve le samedi après-midi 6 juin prochain en concession de Lyon. Est-ce possible ? Merci de me recontacter.',
            'type' => 'essai',
            'car_id' => $carLigier->id,
            'status' => 'pending'
        ]);

        ContactRequest::create([
            'name' => 'Sophie Martin',
            'email' => 'sophie.martin@outlook.fr',
            'phone' => '0789456123',
            'subject' => 'Renseignement sur financement crédit',
            'message' => 'Bonjour, je suis intéressée par l’achat de l’Aixam City Emotion en occasion. J’aurais souhaité obtenir une étude personnalisée de financement par crédit à hauteur de 150 € / mois avec un apport initial de 2 000 €. Merci !',
            'type' => 'contact',
            'car_id' => $carAixam->id,
            'status' => 'pending'
        ]);
    }
}
