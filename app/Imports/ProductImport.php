<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Str;

class ProductImport implements ToCollection
{
    protected $stats = [
        'category_created' => 0,
        'product_created' => 0,
        'skipped' => 0,
    ];

    public function collection(Collection $rows)
    {
        $currentCategory = null;

        foreach ($rows as $row) {
            $colA = trim($row[0] ?? '');
            $colB = $row[1] ?? null;

            if (empty($colA))
                continue;

            // If Col B is empty, it's likely a category header
            if ($colB === null || $colB === '') {
                $categoryName = $colA;
                $category = Category::firstOrCreate(['name' => $categoryName]);
                if ($category->wasRecentlyCreated) {
                    $this->stats['category_created']++;
                }
                $currentCategory = $category;
                continue;
            }

            // If Col B is a number, it's a product
            if (is_numeric($colB) && $currentCategory) {
                $rawName = $colA;

                // Remove leading numbers like "1. ", "10. "
                $name = preg_replace('/^\d+\.\s*/', '', $rawName);
                $name = trim($name);

                $price = (float) $colB;

                // Check if product exists in this category
                $existing = Product::where('category_id', $currentCategory->id)
                    ->where('name', $name)
                    ->first();

                if (!$existing) {
                    Product::create([
                        'category_id' => $currentCategory->id,
                        'name' => $name,
                        'unit_price' => $price,
                        'quantity' => 0,
                        'min_stock_level' => 5,
                    ]);
                    $this->stats['product_created']++;
                } else {
                    $this->stats['skipped']++;
                }
            }
        }
    }

    public function getStats()
    {
        return $this->stats;
    }
}
