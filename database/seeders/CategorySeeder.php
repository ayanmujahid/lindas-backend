<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $navItems = [
            [
                "name" => "Women",
                "children" => [
                    ["name" => "Accessories"],
                    ["name" => "Dress"],
                    ["name" => "Jumpsuit"],
                    ["name" => "Gym Set"],
                    ["name" => "Heels"],
                    ["name" => "Sandals"],
                    ["name" => "Sneakers"],
                    ["name" => "Boots"]
                ]
            ],
            [
                "name" => "Men",
                "children" => [
                    ["name" => "Accessories"],
                    ["name" => "Hats"],
                    ["name" => "Suits"],
                    ["name" => "Shirt"],
                    ["name" => "Pants"],
                    ["name" => "Shoes"],
                    ["name" => "Slides"],
                    ["name" => "Sneakers"]
                ]
            ],
            [
                "name" => "Girls",
                "children" => [
                    ["name" => "Accessories"],
                    ["name" => "Bags"],
                    ["name" => "Dress"],
                    ["name" => "Sets"],
                    ["name" => "Jumpsuit"],
                    ["name" => "Shoes"],
                    ["name" => "Sandals"],
                    ["name" => "Sneakers"],
                    ["name" => "Boots"]
                ]
            ],
            [
                "name" => "Boys",
                "children" => [
                    ["name" => "Accessories"],
                    ["name" => "Hats"],
                    ["name" => "Suits"],
                    ["name" => "Shirt"],
                    ["name" => "Pants"],
                    ["name" => "Shoes"],
                    ["name" => "Slides"],
                    ["name" => "Sneakers"]
                ]
            ],
            [
                "name" => "Baby Girls",
                "children" => [
                    ["name" => "Accessories"],
                    ["name" => "Bags"],
                    ["name" => "Hats"],
                    ["name" => "Dress"],
                    ["name" => "Onesie"],
                    ["name" => "Sets"],
                    ["name" => "Jumpsuit"],
                    ["name" => "Shoes"],
                    ["name" => "Sandals"],
                    ["name" => "Boots"],
                    ["name" => "Sneakers"]
                ]
            ],
            [
                "name" => "Baby Boys",
                "children" => [
                    ["name" => "Accessories"],
                    ["name" => "Hats"],
                    ["name" => "Onesie"],
                    ["name" => "Suits"],
                    ["name" => "Shirt"],
                    ["name" => "Pants"],
                    ["name" => "Shoes"],
                    ["name" => "Slides"],
                    ["name" => "Sneakers"]
                ]
            ],
            [
                "name" => "Home Decor",
                "children" => [
                    ["name" => "Lighting"],
                    ["name" => "Decorating"],
                    ["name" => "Indoor Furniture"],
                    ["name" => "Outdoor Furniture"],
                    ["name" => "Rugs"]
                ]
            ],
            [
                "name" => "Beauty Supplies",
                "children" => [
                    ["name" => "Makeups"],
                    ["name" => "Synthetic Wigs"],
                    ["name" => "Human Hair Wigs"]
                ]
            ],
            [
                "name" => "Design Collection",
                "children" => [
                    ["name" => "Rings"],
                    ["name" => "Bracelet"],
                    ["name" => "Necklace"],
                    ["name" => "Watch"],
                    ["name" => "Belt"],
                    ["name" => "Tights"],
                    ["name" => "Headband"],
                    ["name" => "Perfume"],
                    ["name" => "Phone Cases"],
                    ["name" => "Bottles"],
                    ["name" => "Straps"],
                    ["name" => "Blankets"]
                ]
            ],
            [
                "name" => "Pets",
                "children" => [
                    ["name" => "Accessories"],
                    ["name" => "Carrier"],
                    ["name" => "Clothing"],
                    ["name" => "Shoes"]
                ]
            ],
            [
                "name" => "All Sales",
                "children" => []
            ]
        ];

        foreach ($navItems as $item) {

            if (empty($item['name'])) continue;

            // ======================
            // PARENT
            // ======================
            $parentSlug = Str::slug($item['name']);

            $parent = DB::table('categories')
                ->where('slug', $parentSlug)
                ->where('parent_id', 0)
                ->first();

            if ($parent) {
                $parentId = $parent->id;
            } else {
                $parentId = DB::table('categories')->insertGetId([
                    'name' => $parentSlug,
                    'slug' => $parentSlug,
                    'parent_id' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // ======================
            // CHILDREN
            // ======================
            if (!empty($item['children'])) {

                foreach ($item['children'] as $child) {

                    if (empty($child['name'])) continue;

                    $childSlug = Str::slug($child['name']) . '-' . $parentId;

                    $exists = DB::table('categories')
                        ->where('slug', $childSlug)
                        ->where('parent_id', $parentId)
                        ->first();

                    if ($exists) continue;

                    DB::table('categories')->insert([
                        'name' => $childSlug,
                        'slug' => $childSlug,
                        'parent_id' => $parentId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}