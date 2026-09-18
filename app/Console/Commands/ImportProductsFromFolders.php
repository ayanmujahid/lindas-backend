<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\ProductOption;
use App\Models\ProductOptionValue;
use App\Models\ProductVariationOption;
use Illuminate\Support\Str;
use File;

class ImportProductsFromFolders extends Command
{
    protected $signature = 'import:yupoo';
    protected $description = 'Import Yupoo products';

    public function handle()
    {
        $basePath = storage_path('app/public/yupoo');

        $seriesMap = [
            '_18' => 'Moncler',
            '1' => 'Christian Dior',
            '001__75' => 'Hermes',
            '1__25' => 'Ray Ban',
            '002' => 'Celine',
            '002__65' => 'LV',
            '003' => 'Celine',
            'BB' => 'Balenciaga',
            'CB' => 'Chanel',
            'CD' => 'Christian Dior',
            'CE' => 'Celine',
            'DB' => 'Christian Dior',
            'FB' => 'Fendi',
            'G' => 'Gucci',
            'GB' => 'Gucci',
            'GY' => 'Goyard',
            'H' => 'Hermes',
            'HB' => 'Hermes',
            'JB' => 'Jacquemus',
            'L' => 'LV',
            'LB' => 'LV',
            'LW' => 'LV',
            'MB' => 'Miu Miu',
            'PB' => 'Prada',
            'PD' => 'Prada',
            'PR' => 'Prada',
            'PU' => 'YSL',
            'YB' => 'YSL',
        ];

        $folders = File::directories($basePath);

        $createdCategories = [];

        foreach ($folders as $folderPath) {
            $folderName = basename($folderPath);

            $prefix = $this->detectPrefix($folderName, $seriesMap);

            if (!$prefix) {
                $this->warn("Skipped: $folderName");
                continue;
            }

            $brandName = $seriesMap[$prefix];

            // Create category
            if (!isset($createdCategories[$prefix])) {
                $category = Category::firstOrCreate(
                    ['name' => $brandName],
                    [
                        'slug' => Str::slug($brandName),
                        'parent_id' => 1,
                        'is_active' => 1,
                    ]
                );

                // Assign category image (first image from first folder)
                $images = $this->getImages($folderPath);
                if (!empty($images)) {
                    // Save image manually if needed
                }

                $createdCategories[$prefix] = $category;
            }

            $category = $createdCategories[$prefix];

            // Create product
            $product = Product::create([
                'product_name' => $brandName . ' ' . $folderName,
                'product_slug' => Str::slug($brandName . '-' . $folderName),
                'price' => 150,
                'is_active' => 1,
                'type' => 1,
                'category_id' => $category->id, // ✅ FIX
            ]);

            $product->categories()->attach($category->id);

            // Create SIZE option
            $option = ProductOption::create([
                'label' => 'SIZE',
                'product_id' => $product->id,
            ]);

            $sizes = [
                ['Small', 150],
                ['Medium', 180],
                ['Large', 200],
            ];

            $optionValues = [];

            foreach ($sizes as $size) {
                $optionValues[] = ProductOptionValue::create([
                    'product_id' => $product->id,
                    'product_option_id' => $option->id,
                    'value' => strtoupper($size[0]),
                ]);
            }

            $images = $this->getImages($folderPath);

            // Create variations
            foreach ($sizes as $index => $size) {
                $variation = ProductVariation::create([
                    'product_id' => $product->id,
                    'price' => $size[1],
                    'in_stock' => 1,
                    'is_default' => $index == 0 ? 1 : 0,
                    'images' => json_encode($images),
                ]);

                ProductVariationOption::create([
                    'product_id' => $product->id,
                    'product_variation_id' => $variation->id,
                    'product_option_value_id' => $optionValues[$index]->id,
                ]);
            }

            $this->info("Created: $folderName");
        }

        $this->info("IMPORT COMPLETE ✅");
    }

    private function detectPrefix($folderName, $seriesMap)
    {
        // Sort keys by length DESC to match longest first
        uksort($seriesMap, function ($a, $b) {
            return strlen($b) - strlen($a);
        });

        foreach ($seriesMap as $key => $value) {
            if (stripos($folderName, $key) === 0) {
                return strtoupper($key);
            }
        }

        return null;
    }

    private function getImages($folderPath)
    {
        $files = File::files($folderPath);

        return collect($files)->map(function ($file) use ($folderPath) {
            return 'storage/yupoo/' . basename($folderPath) . '/' . $file->getFilename();
        })->toArray();
    }
}
