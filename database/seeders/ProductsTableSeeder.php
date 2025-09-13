<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        // generate produk sesuai jumlah list di factory (misal 50)
        Product::factory()->count(20)->create();
    }
}
