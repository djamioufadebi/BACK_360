<?php

namespace Modules\ProductManagement\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Category;
use Modules\ProductManagement\Entities\Product;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Model::unguard();
        $categories = [
            [
                'name' => 'Cachets',
                'description' => 'Cachets',
                'product_type' => 'ARTICLE',
                'children' => [
                    [
                        'name' => 'Tampon rond',
                        'category_id' => 1,
                        'price' => 5000,
                        'partner_price' => 4900,
                        'description' => 'Pour tamponner un document avec un tampon rond',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'product_type' => 'SERVICE',
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon rectangle',
                        'category_id' => 1,
                        'price' => 4000,
                        'partner_price' => 3800,
                        'description' => 'Pour tamponner un document avec un tampon rectange',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon carré',
                        'category_id' => 1,
                        'price' => 3800,
                        'partner_price' => 3500,
                        'description' => 'Pour tamponner un document avec un tampon carré',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon oval',
                        'category_id' => 1,
                        'price' => 4000,
                        'partner_price' => 3800,
                        'description' => 'Pour tamponner un document avec un tampon oval',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon persp',
                        'category_id' => 1,
                        'price' => 5200,
                        'partner_price' => 5000,
                        'description' => 'Pour tamponner un document avec un tampon persp',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon textile',
                        'category_id' => 1,
                        'price' => 5000,
                        'partner_price' => 4900,
                        'description' => 'Pour tamponner un document avec un tampon textile',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon dateur',
                        'category_id' => 1,
                        'price' => 4500,
                        'partner_price' => 4200,
                        'description' => 'Pour tamponner un document avec un tampon dateur',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon fidélité',
                        'category_id' => 1,
                        'price' => 5000,
                        'partner_price' => 3900,
                        'description' => 'Pour tamponner un document avec un tampon fidélité',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon papre bag',
                        'category_id' => 1,
                        'price' => 2600,
                        'partner_price' => 2400,
                        'description' => 'Pour tamponner un document avec un tampon papre bag',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon formulues commerciales',
                        'category_id' => 1,
                        'price' => 6000,
                        'partner_price' => 5900,
                        'description' => 'Pour tamponner un document avec un tampon formulues commerciales',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Tampon sec',
                        'category_id' => 1,
                        'price' => 5000,
                        'partner_price' => 4900,
                        'description' => 'Pour tamponner un document avec un tampon sec',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => "Cassettes d'encrage",
                        'category_id' => 1,
                        'price' => 8000,
                        'partner_price' => 7600,
                        'description' => "Cassettes d'encrage",
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Boitiers vide',
                        'category_id' => 1,
                        'price' => 6000,
                        'partner_price' => 5800,
                        'description' => 'Boitiers vide',
                        'is_highlighted_product' => false,
                        'image_path' => null,
                        'caracteristics' => [],
                        'product_type' => 'ARTICLE',
                    ],
                ],
            ],

            [
                'name' => 'Imprimeries',
                'description' => 'Imprimeries',
                'product_type' => 'ARTICLE',
                'children' => [
                    [
                        'name' => 'Carterie',
                        'description' => 'Carterie',
                        'product_type' => 'ARTICLE',
                        'products' => [

                            [
                                'name' => 'Cartes de visite',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Cartes de visite',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Carton invitation',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Carton invitation',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Carte postale',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Carte postale',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Kit carte de fidélité',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Kit carte de fidélité',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Carte Données variables',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Carte Données variables',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Carte PVC',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Carte PVC',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Carte à messages',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Carte à messages',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Carte de vœux',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Carte de vœux',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Marque-pages',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Marque-pages',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Cartes de correspondance',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Cartes de correspondance',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Faire-part de naissance',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Faire-part de naissance',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Bon cadeau',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Bon cadeau',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Chemise à rabat',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Chemise à rabat',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Calendrier Publicitaire',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Calendrier Publicitaire',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Faire-part de décès',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Faire-part de décès',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Chevalets de Table',
                                'price' => 6000,
                                'partner_price' => 5800,
                                'description' => 'Chevalets de Table',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],

                        ],
                    ],

                    [
                        'name' => 'Étiquette et sticker Adhésifs',
                        'description' => 'Étiquette et sticker Adhésifs',
                        'product_type' => 'ARTICLE',
                        'products' => [
                            [
                                'name' => 'Étiquette en Rouleau',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Étiquette en Rouleau',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Sticker autocollant petit format',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Sticker autocollant petit format',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Vinyle adhésif grand format',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Vinyle adhésif grand format',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Sticker Autocollant avec découpe',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Sticker Autocollant avec découpe',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Marquage véhicule',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Marquage véhicule',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Étiquette perforée',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Étiquette perforée',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Doming',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Doming',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Sticker aimanté',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Sticker aimanté',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Collerette pour bouteille',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Collerette pour bouteille',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Autres étiquettes en rouleau',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Autres étiquettes en rouleau',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Vinyles Vierges',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Vinyles Vierges',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Etiquettes Vierges',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Etiquettes Vierges',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],

                        ],
                    ],

                    [
                        'name' => 'Papeterie',
                        'description' => 'Papeterie',
                        'product_type' => 'ARTICLE',
                        'products' => [
                            [
                                'name' => 'Enveloppes',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Enveloppes',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Têtes de lettre',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Têtes de lettre',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Blocs-notes',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Blocs-notes',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Autocopiants',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Autocopiants',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Sous-main',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Sous-main',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Affiches',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Affiches',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Sets de table papier personnalisés',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Sets de table papier personnalisés',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Serviettes en papier',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Serviettes en papier',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Serviettes à cocktail',
                                'price' => 4400,
                                'partner_price' => 4200,
                                'description' => 'Serviettes à cocktail',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'ARTICLE',
                                'caracteristics' => [],
                            ],

                        ],
                    ],

                    [
                        'name' => 'Resto - Hotels',
                        'description' => 'Resto - Hotels',
                        'product_type' => 'SERVICE',
                        'products' => [
                            [
                                'name' => 'Menu',
                                'price' => 8000,
                                'partner_price' => 7500,
                                'description' => 'Menu',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'SERVICE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Sous-bocks',
                                'price' => 8000,
                                'partner_price' => 7500,
                                'description' => 'Sous-bocks',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'SERVICE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Tickets bar',
                                'price' => 8000,
                                'partner_price' => 7500,
                                'description' => 'Tickets bar',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'SERVICE',
                                'caracteristics' => [],
                            ],
                            [
                                'name' => 'Accroche-portes',
                                'price' => 8000,
                                'partner_price' => 7500,
                                'description' => 'Accroche-portes',
                                'is_highlighted_product' => false,
                                'image_path' => null,
                                'product_type' => 'SERVICE',
                                'caracteristics' => [],
                            ],

                        ],
                    ],

                    [
                        'name' => 'Nos livres',
                        'description' => 'Nos livres',
                        'product_type' => 'ARTICLE',
                    ],

                    [
                        'name' => 'Brochure livre',
                        'description' => 'Brochure livre',
                        'product_type' => 'ARTICLE',
                    ],
                ],
            ],

            [
                'name' => 'Cadeaux d\'affaire /Objet pubs',
                'description' => 'Cadeaux d\'affaire / Objet pubs',
                'product_type' => 'ARTICLE',
                'children' => [
                    [
                        'name' => 'Mugs, gobelets et gourdes',
                        'description' => 'Mugs, gobelets et gourdes',
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Evénementiel',
                        'description' => 'Evénementiel',
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Business',
                        'description' => 'Business',
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Ecriture et Bureau ',
                        'description' => 'Ecriture et Bureau ',
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'High Tech',
                        'description' => 'High Tech',
                        'product_type' => 'ARTICLE',
                    ],
                ],
            ],

            [
                'name' => 'Branding',
                'description' => 'Branding',
                'product_type' => 'SERVICE',
                'children' => [
                    [
                        'name' => 'Affichage publicitaire ',
                        'description' => 'Affichage publicitaire ',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Signalétique et grand format ',
                        'description' => 'Signalétique et grand format ',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Supports souples',
                        'description' => 'Supports souples',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Stands',
                        'description' => 'Stands',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Panneau publicitaire',
                        'description' => 'Panneau publicitaire',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'PLV',
                        'description' => 'PLV',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Accessoires',
                        'description' => 'Accessoires',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'PLV Expo Stand',
                        'description' => 'PLV Expo Stand',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Signalétique',
                        'description' => 'Signalétique',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Supports rigides',
                        'description' => 'Supports rigides',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Bâches et banderoles ',
                        'description' => 'Bâches et banderoles ',
                        'product_type' => 'SERVICE',
                    ],
                ],
            ],

            [
                'name' => 'Cadres/Déco',
                'description' => 'Cadres/Déco',
                'product_type' => 'SERVICE',
                'children' => [
                    [
                        'name' => 'Maison et Déco',
                        'description' => 'Maison et Déco',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Cadres ',
                        'description' => 'Cadres ',
                        'product_type' => 'SERVICE',
                    ],

                ],
            ],

            [
                'name' => 'Packaging et sacs',
                'description' => 'Packaging et sacs',
                'product_type' => 'ARTICLE',
                'children' => [
                    [
                        'name' => 'Packaging ',
                        'description' => 'Packaging ',
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Sacs ',
                        'description' => 'Sacs ',
                        'product_type' => 'ARTICLE',
                    ],

                ],
            ],

            [
                'name' => 'Bonneterie/Textile',
                'description' => 'Bonneterie/Textile',
                'product_type' => 'ARTICLE',
                'children' => [
                    [
                        'name' => 'Textile ',
                        'description' => 'Textile ',
                        'product_type' => 'ARTICLE',
                    ],
                    [
                        'name' => 'Bonneterie ',
                        'description' => 'Bonneterie ',
                        'product_type' => 'ARTICLE',
                    ],

                ],
            ],

            [
                'name' => 'Services',
                'description' => 'SERVICES',
                'product_type' => 'SERVICE',
                'children' => [
                    [
                        'name' => 'Communication & Régie ',
                        'description' => 'Communication & Régie ',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Graphisme ',
                        'description' => 'Graphisme ',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Formation ',
                        'description' => 'Formation ',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Reportages Photo/Vidéo',
                        'description' => 'Reportages Photo/Vidéo',
                        'product_type' => 'SERVICE',
                    ],
                    [
                        'name' => 'Location',
                        'description' => 'Location',
                        'product_type' => 'SERVICE',
                    ],

                ],
            ],
        ];

        try {
            DB::beginTransaction();
            foreach ($categories as $category) {
                $this->createCategoryWithChildren($category);
            }
            DB::commit();
        } catch (\Throwable $e) {
            Log::info($e);
            DB::rollBack();
        }
    }

    public function createCategoryWithChildren($data, $parent_id = null)
    {
        $category = Category::create([
            'name' => $data['name'],
            'description' => $data['description'],
            'image_path' => $data['image'] ?? null,
            'product_type' => $data['product_type'],
            'parent_id' => $parent_id,
            'icon_path' => 'icon',
        ]);
        if (isset($data['products'])) {
            foreach ($data['products'] as $product) {
                Log::info($product);
                $next_id = getNextModelIDForProduct($product['product_type']);
                $prefix = '';
                if ($product['product_type'] === 'ARTICLE') {
                    $prefix = 'RA';
                }else{
                    $prefix = 'RS';
                }

                Product::create([
                    'reference' => generateRegistration($prefix, $next_id),
                    'category_id' => $category->id,
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'image_path' => $product['image_path'],
                    'partner_price' => $product['partner_price'],
                    'price' => $product['price'],
                    'is_highlighted_product' => $product['is_highlighted_product'],
                ]);
                // $this->createCategoryWithChildren($child, $category->id);
            }
        }

        if (isset($data['children'])) {
            foreach ($data['children'] as $child) {
                $this->createCategoryWithChildren($child, $category->id);
            }
        }

        return $category;
    }
}
