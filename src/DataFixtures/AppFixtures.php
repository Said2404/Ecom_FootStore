<?php

namespace App\DataFixtures;

use App\Entity\Address;
use App\Entity\Category;
use App\Entity\CreditCard;
use App\Entity\Image;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;
use App\Entity\User;
use App\Enum\OrderStatus;
use App\Enum\ProductStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use App\Entity\Size;
use App\Service\CartService;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function getDependencies(): array
    {
        return [SizeFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // ============================================
        // 1️⃣ CRÉER LES CATÉGORIES
        // ============================================
        $categories = [];
        $categoryData = [
            [
                'name' => 'category.shoes_football',
                'description' => 'Chaussures de football professionnelles et de haute qualité pour tous les niveaux'
            ],
            [
                'name' => 'category.jerseys',
                'description' => 'Maillots de foot officiels et répliques des plus grandes équipes'
            ],
            [
                'name' => 'category.protections',
                'description' => 'Chevilles, genoux, jambes, coudes et protège-tibias'
            ],
            [
                'name' => 'category.balls',
                'description' => 'Ballons officiels et ballons d\'entraînement'
            ]
        ];

        foreach ($categoryData as $data) {
            $category = new Category();
            $category->setName($data['name']);
            $category->setDescription($data['description']);
            $manager->persist($category);
            $categories[] = $category;
        }

        $manager->flush();

        // ============================================
        // 2️⃣ CRÉER LES PRODUITS (40+ variés)
        // ============================================
        $products = [];
        $productData = [
            // CHAUSSURES (12)
            [
                'name' => 'Nike Phantom 6 Elite FG',
                'price' => 199.99,
                'description' => 'Chaussures professionnelles Nike Phantom 6 Elite FG pour terrain ferme. Conçues pour les joueurs de haut niveau cherchant une touche de ballon exceptionnelle.',
                'stock' => 45,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1200/product/n/i/nike_hj2147-003-phsrh000.webp'
            ],
            [
                'name' => 'Adidas Predator Pro FT FG',
                'price' => 189.99,
                'description' => 'Les Adidas Predator Pro offrent une traction supérieure et un contrôle de ballon inégalé pour les terrains fermes.',
                'stock' => 38,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1200/product/a/d/adidas_js4073_1_footwear_photography_side_lateral_center_view_white-nw092325.webp'
            ],
            [
                'name' => 'Puma Future Pro FG/AG',
                'price' => 140.00,
                'description' => 'Chaussures Puma Future Pro pour un jeu rapide et dynamique. Parfaites pour les ailiers et les meneur de jeu.',
                'stock' => 52,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1200/product/p/u/puma_107924-01_bluemazing-puma-white-electric-peppermint_2.webp'
            ],
            [
                'name' => 'Nike Mercurial Superfly 10 Elite FG',
                'price' => 219.99,
                'description' => 'La vitesse incarnée. Nike Mercurial Superfly 10 pour les attaquants ultra-rapides.',
                'stock' => 28,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1200/product/n/i/nike_fq1454-301-phsrh000.webp'
            ],
            [
                'name' => 'Adidas Copa Sense.1 FG',
                'price' => 169.99,
                'description' => 'Chaussures Adidas Copa Sense pour un contrôle de ballon naturel et confortable.',
                'stock' => 41,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1200/product/a/d/adidas_gw3605_1_footwear_photography_side_lateral_center_view_white_000.webp'
            ],
            [
                'name' => 'Puma Ultra Ultimate FG/AG',
                'price' => 149.99,
                'description' => 'Chaussures Puma Ultra Ultimate légères et réactives pour un jeu offensif.',
                'stock' => 35,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1200/product/p/u/puma_107744-03_0-nw102924.webp'
            ],
            [
                'name' => 'Nike Phantom 6 Low Elite FG',
                'price' => 280.00,
                'description' => 'Puissance et contrôle avec la Nike Phantom 6 Low Elite.',
                'stock' => 0,
                'status' => ProductStatus::OUT_OF_STOCK,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1800/product/n/i/nike_im9604-300-phsrh000-nw110625.webp'
            ],
            [
                'name' => 'Adidas Predator Accuracy AG',
                'price' => 120.00,
                'description' => 'Version AG (terrain mixte) du Adidas Predator pour polyvalence maximale.',
                'stock' => 25,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1800/product/a/d/adidas_gw4613_1_footwear_photography_side_lateral_center_view_white.webp'
            ],
            [
                'name' => 'New Balance Tekela V4 FG',
                'price' => 139.99,
                'description' => 'Chaussures New Balance Tekela pour un bon rapport qualité-prix.',
                'stock' => 30,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://thumblr.uniid.it/product/355369/4162e3846daa.jpg?width=1920&format=webp&q=75'
            ],
            [
                'name' => 'Puma Ultra Ultimate FG',
                'price' => 164.99,
                'description' => 'Ultra légères et ultra rapides pour les joueurs de vitesse.',
                'stock' => 15,
                'status' => ProductStatus::PRE_ORDER,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1200/product/p/u/puma_107750-03_0-nw102924.webp'
            ],
            [
                'name' => 'Mercurial Vapor 16 Elite « Kylian Mbappé » FG',
                'price' => 229.99,
                'description' => 'Le graal de la vitesse. Nike Vapor 16 Elite pour les attaquants de classe mondiale.',
                'stock' => 12,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://cdn.blazimg.com/1200/product/n/i/nike_fq8683-801-phsrh000-nw110625.webp'
            ],
            [
                'name' => 'Nike Air Zoom Mercurial Superfly 10 Elite FG',
                'price' => 289.99,
                'description' => 'Le classique intemporel. Nike Air Zoom Mercurial Superfly 10 Elite pour le contrôle et le confort.',
                'stock' => 60,
                'status' => ProductStatus::AVAILABLE,
                'category' => 0,
                'image' => 'https://thumblr.uniid.it/product/384410/7eb16b95af86.jpg'
            ],

            // MAILLOTS (12)
            [
                'name' => 'Maillot Third Liverpool FC 2025/26',
                'price' => 89.99,
                'description' => 'Maillot Third officiel de Liverpool FC pour la saison 2025/26 avec design moderne et épuré.',
                'stock' => 78,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/a/d/adidas_jv6428_2.webp'
            ],
            [
                'name' => 'Maillot Domicile Authentique Real Madrid 2025/26',
                'price' => 120.99,
                'description' => 'Maillot officiel domicile authentique du Real Madrid blanc immaculé pour la saison 2025/26.',
                'stock' => 95,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/a/d/adidas_jv5918_1_apparel_photography_front_center_view_white.webp'
            ],
            [
                'name' => 'Maillot Domicile PSG 2025/26',
                'price' => 84.99,
                'description' => 'Maillot officiel domicile du Paris Saint-Germain bleu et rouge pour la saison 2025/26.',
                'stock' => 87,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/2/0/2025_nike_hj4593-411_1.webp'
            ],
            [
                'name' => 'Maillot Extérieur OL 2025/26',
                'price' => 84.99,
                'description' => 'Maillot officiel extérieur de l\'Olympique Lyonnais pour la saison 2025/26 avec design blanc élégant.',
                'stock' => 74,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/a/d/adidas_jd1393_1_apparel_photography_front_center_view_white.webp'
            ],
            [
                'name' => 'Maillot Third Authentique Arsenal 2025/26',
                'price' => 109.99,
                'description' => 'Maillot Third authentique d\'Arsenal pour la saison 2025/26 avec design unique et moderne.',
                'stock' => 81,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/a/d/adidas_ji9554_0.webp'
            ],
            [
                'name' => 'Maillot Domicile FC Barcelone 2025/26',
                'price' => 79.99,
                'description' => 'Maillot officiel domicile du FC Barcelone blaugrana pour la saison 2025/26.',
                'stock' => 68,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/n/i/nike_hj4590-456-phsfh001.webp'
            ],
            [
                'name' => 'Maillot Domicile Manchester United 2025/26',
                'price' => 84.99,
                'description' => 'Maillot officiel domicile de Manchester United rouge pour la saison 2025/26.',
                'stock' => 72,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/a/d/adidas_ji7428_1_apparel_photography_front_center_view_white.webp'
            ],
            [
                'name' => 'Maillot Domicile OM 2025/26',
                'price' => 79.99,
                'description' => 'Maillot officiel domicile de l\'Olympique de Marseille blanc et bleu pour la saison 2025/26.',
                'stock' => 59,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/p/u/puma_779801-01_1.webp'
            ],
            [
                'name' => 'Maillot Domicile Milan AC 2025/26',
                'price' => 84.99,
                'description' => 'Maillot officiel domicile de l\'AC Milan à rayures rouges et noires pour la saison 2025/26.',
                'stock' => 66,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/p/u/puma_779962-01_1-nw082525.webp'
            ],
            [
                'name' => 'Maillot Fourth Manchester City 2025/26',
                'price' => 79.99,
                'description' => 'Maillot Fourth de Manchester City pour la saison 2025/26 avec design exclusif.',
                'stock' => 0,
                'status' => ProductStatus::OUT_OF_STOCK,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/p/u/puma-782692-04-green-1.webp'
            ],
            [
                'name' => 'Maillot Domicile Juventus Turin 2025/26',
                'price' => 79.99,
                'description' => 'Maillot officiel domicile de la Juventus à rayures blanches et noires pour la saison 2025/26.',
                'stock' => 48,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/a/d/adidas_jj4320_1_apparel_photography_front_center_view_white.webp'
            ],
            [
                'name' => 'Maillot Domicile Metz 2025/26',
                'price' => 84.99,
                'description' => 'Maillot officiel domicile du FC Metz pour la saison 2025/26 avec couleurs rouge et blanc.',
                'stock' => 55,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/k/a/kappa_35215iw-s02_rouge_1.webp'
            ],
            [
                'name' => 'Maillot Domicile Al-Nassr FC 2025/26',
                'price' => 70.00,
                'description' => 'Maillot officiel domicile d\'Al-Nassr FC pour la saison 2025/26 avec design premium.',
                'stock' => 51,
                'status' => ProductStatus::AVAILABLE,
                'category' => 1,
                'image' => 'https://cdn.blazimg.com/1200/product/a/d/adidas_jn7987_1_apparel_photography_front_center_view_white.webp'
            ],


            // PROTECTIONS (5) - Chevilles, Genoux, Jambes, Coudes, Protège-tibias
            [
                'name' => 'Protège-chevilles Pro-X Ankle',
                'price' => 19.99,
                'description' => 'Protège-chevilles Pro-X Ankle offrant un maintien professionnel et une stabilité optimale pour les joueurs de tous niveaux.',
                'stock' => 85,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1200/product/a/g/ag490219_1.webp'
            ],
            [
                'name' => 'Chevillère Support Lace Up',
                'price' => 33.99,
                'description' => 'Chevillère Support Lace Up avec système d"attache avancé pour un soutien cheville renforcé et ajustable.',
                'stock' => 85,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1200/product/l/7/l700060-200_0.webp'
            ],
            [
                'name' => 'Genouillère à double charnière articulée',
                'price' => 72.99,
                'description' => 'Genouillère premium avec double charnière articulée pour une stabilité supérieure et une protection maximale du genou.',
                'stock' => 92,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1200/product/4/2/429r.webp'
            ],
            [
                'name' => 'Genouillère pro open patella 3.0',
                'price' => 40.00,
                'description' => 'Genouillère pro open patella 3.0 conçue pour protéger la rotule avec efficacité tout en permettant une liberté de mouvement.',
                'stock' => 92,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1200/product/6/4/6446x-wh_0_6446x-wh.webp'
            ],
            [
                'name' => 'Manchon de compression jambe hex',
                'price' => 34.99,
                'description' => 'Manchon de compression jambe hex haute performance pour une protection de jambe complète et une récupération accélérée.',
                'stock' => 78,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1200/product/6/4/6446x-wh_0_6446x-wh.webp'
            ],
            [
                'name' => 'Manchon jambe football Confortables',
                'price' => 9.99,
                'description' => 'Manchon jambe football ultra-confortable et léger pour une protection accessible sans sacrifier le confort de jeu.',
                'stock' => 78,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1200/product/s/e/se0174-011-vpsrh001.webp'
            ],
            
            [
                'name' => 'Coudière LO1628',
                'price' => 12.99,
                'description' => 'Coudière LO1628 robuste et légère pour une protection efficace du coude lors des chutes et glissades.',
                'stock' => 65,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1800/product/h/m/hms_17-25-016_noir-orange_1.webp'
            ],
                        
            [
                'name' => 'Coudière pro elite 2.0',
                'price' => 19.99,
                'description' => 'Coudière pro elite 2.0 premium pour une protection d"élite avec amorti maximal et maintien professionnel.',
                'stock' => 65,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1200/product/n/i/nike-pro-elite-sleeve.webp'
            ],
            [
                'name' => 'Protège-tibias Mercurial Lite "Kylian Mbappé" FG/MG',
                'price' => 27.99,
                'description' => 'Protège-tibias Mercurial Lite inspiré par Kylian Mbappé offrant protection maximale et design aérodynamique.',
                'stock' => 100,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1200/product/n/i/nike_im4970-838_0.webp'
            ],
            [
                'name' => 'Protège-tibias Mercurial Lite',
                'price' => 12.99,
                'description' => 'Protège-tibias Mercurial Lite léger et fiable pour une protection tibiale optimale en toute légèreté.',
                'stock' => 100,
                'status' => ProductStatus::AVAILABLE,
                'category' => 2,
                'image' => 'https://cdn.blazimg.com/1200/product/n/i/nike_dn3611-010-phcfz001-nw112724.webp'
            ],

            // BALLONS (5)
            [
                'name' => 'Ballon de Football Adidas Coupe du Monde 2026',
                'price' => 29.99,
                'description' => 'Ballon de Football Adidas Coupe du Monde 2026 officiel FIFA approuvé pour tous les matchs et entraînements professionnels.',
                'stock' => 42,
                'status' => ProductStatus::AVAILABLE,
                'category' => 3,
                'image' => 'https://i0.wp.com/www.ballesdesport.com/wp-content/uploads/2025/11/JD8168_1_HARDWARE_Photography_Fr.jpg?w=800&ssl=1'
            ],
            [
                'name' => 'Ballon de Football Adidas du Real Madrid 2025/26',
                'price' => 24.99,
                'description' => 'Ballon de Football Adidas du Real Madrid 2025/26 pour entraînement et matchs amicaux avec design exclusif du club.',
                'stock' => 88,
                'status' => ProductStatus::AVAILABLE,
                'category' => 3,
                'image' => 'https://i0.wp.com/www.ballesdesport.com/wp-content/uploads/2025/09/JN7360_2_HARDWARE_Photography_Ba.jpg?w=800&ssl=1'
            ],
            [
                'name' => 'Ballon de Football Adidas Ligue des Champions 2025/2026 Match Officiel',
                'price' => 109.99,
                'description' => 'Ballon de Football Adidas Ligue des Champions 2025/2026 Match Officiel premium pour entraînement intensif et matchs professionnels.',
                'stock' => 56,
                'status' => ProductStatus::AVAILABLE,
                'category' => 3,
                'image' => 'https://i0.wp.com/www.ballesdesport.com/wp-content/uploads/2025/09/JD0188_1_HARDWARE_Photography_Fr.jpg?w=800&ssl=1'
            ],
            [
                'name' => 'Ballon de Football Adidas de la Juventus 2025/2026',
                'price' => 24.99,
                'description' => 'Ballon de Football Adidas de la Juventus 2025/2026 robuste pour sessions d\'entraînement intensif.',
                'stock' => 150,
                'status' => ProductStatus::AVAILABLE,
                'category' => 3,
                'image' => 'https://i0.wp.com/www.ballesdesport.com/wp-content/uploads/2025/09/JN7321_1_HARDWARE_Photography_Fr.jpg?w=800&ssl=1'
            ],
            [
                'name' => 'Ballon de Football Adidas Coupe du monde Féminine Espagne 2023',
                'price' => 49.99,
                'description' => 'Ballon de Football Adidas Coupe du Monde Féminine Espagne 2023 officiel pour le futsal avec rebond et contrôle réduits.',
                'stock' => 72,
                'status' => ProductStatus::AVAILABLE,
                'category' => 3,
                'image' => 'https://i0.wp.com/www.ballesdesport.com/wp-content/uploads/2025/09/JN7294_1_HARDWARE_Photography_Fr.jpg?w=800&ssl=1'
            ]
        ];

        foreach ($productData as $data) {
            $product = new Product();
            $product->setName($data['name']);
            $product->setPrice((string) $data['price']);
            $product->setDescription($data['description']);
            $product->setStock($data['stock']);
            $product->setStatus($data['status']);
            $product->setCategory($categories[$data['category']]);

            // Ajouter une image
            $image = new Image();
            $image->setUrl($data['image']);
            $image->setAltText($data['name']);
            $product->addImage($image);

            // ✅ Assigner les tailles appropriées en fonction de la catégorie
            $categoryIndex = $data['category'];
            if ($categoryIndex === 0) {
                // Catégorie "Chaussures" : assigner les tailles de chaussures (36-46)
                $shoeSizes = ['36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46'];
                foreach ($shoeSizes as $sizeValue) {
                    $size = $manager->getRepository(Size::class)->findOneBy(['size' => $sizeValue, 'type' => 'shoe']);
                    if ($size) {
                        $product->addSize($size);
                    }
                }
            } elseif ($categoryIndex === 1) {
                // Catégorie "Maillots" : assigner les tailles de vêtements (XS-XXL)
                $clothingSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
                foreach ($clothingSizes as $sizeValue) {
                    $size = $manager->getRepository(Size::class)->findOneBy(['size' => $sizeValue, 'type' => 'clothing']);
                    if ($size) {
                        $product->addSize($size);
                    }
                }
            }
            // Pour les autres catégories (protections, ballons), pas de tailles

            $manager->persist($product);
            $products[] = $product;
        }

        $manager->flush();

        // Créer les utilisateurs
        $adminUser = new User();
        $adminUser->setEmail('admin@footstore.local');
        $adminUser->setFirstName('Admin');
        $adminUser->setLastName('User');
        $adminUser->setRoles(['ROLE_ADMIN', 'ROLE_USER']);
        $adminUser->setPassword($this->passwordHasher->hashPassword($adminUser, 'admin123'));
        $manager->persist($adminUser);

        $clientUser = new User();
        $clientUser->setEmail('user@footstore.local');
        $clientUser->setFirstName('Jean');
        $clientUser->setLastName('Dupont');
        $clientUser->setRoles(['ROLE_USER']);
        $clientUser->setPassword($this->passwordHasher->hashPassword($clientUser, 'user123'));
        $manager->persist($clientUser);

        // Garder seulement admin et user
        $users = [$adminUser, $clientUser];

        $manager->flush();

        // Créer les adresses uniquement pour admin et user
        foreach ($users as $user) {
            for ($i = 0; $i < $faker->numberBetween(1, 3); $i++) {
                $address = new Address();
                $address->setStreet($faker->streetAddress());
                $address->setPostalCode($faker->postcode());
                $address->setCity($faker->city());
                $address->setCountry('France');
                $address->setUser($user);
                $manager->persist($address);
            }
        }

        $manager->flush();

        // Créer les cartes bancaires uniquement pour admin et user
        foreach ($users as $user) {
            for ($i = 0; $i < $faker->numberBetween(0, 2); $i++) {
                $card = new CreditCard();
                $card->setNumber($faker->creditCardNumber());
                $card->setExpirationDate($faker->creditCardExpirationDateString());
                $card->setCvv($faker->numerify('###'));
                $card->setUser($user);
                $card->setIsDefault($i === 0); // Première carte par défaut
                $manager->persist($card);
            }
        }

        $manager->flush();
    }
}
