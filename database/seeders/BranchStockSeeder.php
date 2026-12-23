<?php

namespace Database\Seeders;

use App\Models\BranchStock;
use App\Models\Organization;
use App\Models\Product;
use Illuminate\Database\Seeder;

class BranchStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = Organization::where('org_type', 'branch')->get();
        $products = Product::all();

        foreach ($branches as $branch) {
            foreach ($products as $index => $product) {
                BranchStock::updateOrCreate(
                    [
                        'branch_id' => $branch->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'quantity' => 50 + ($index * 10),
                        'reorder_level' => 15.00,
                    ]
                );
            }
        }
    }
}
