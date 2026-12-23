<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'sku' => 'PCH-ESP-001',
                'barcode' => '4800001000011',
                'name' => 'Iced Spanish Latte (16oz)',
                'category_name' => 'Iced Coffee',
                'selling_price' => 135.00,
            ],
            [
                'sku' => 'PCH-ESP-002',
                'barcode' => '4800001000028',
                'name' => 'Caramel Macchiato (16oz)',
                'category_name' => 'Iced Coffee',
                'selling_price' => 145.00,
            ],
            [
                'sku' => 'PCH-HOT-003',
                'barcode' => '4800001000035',
                'name' => 'Classic Americano (12oz)',
                'category_name' => 'Hot Coffee',
                'selling_price' => 95.00,
            ],
            [
                'sku' => 'PCH-MAT-004',
                'barcode' => '4800001000042',
                'name' => 'Dirty Matcha Latte (16oz)',
                'category_name' => 'Specialty',
                'selling_price' => 155.00,
            ],
            [
                'sku' => 'PCH-PAS-005',
                'barcode' => '4800001000059',
                'name' => 'Butter Croissant',
                'category_name' => 'Pastries',
                'selling_price' => 85.00,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }
    }
}
