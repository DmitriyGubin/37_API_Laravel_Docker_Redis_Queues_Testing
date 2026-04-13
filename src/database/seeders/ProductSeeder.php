<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Sequence;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::factory()
            ->count(6)
            ->sequence(
                ['name' => 'prod_1'],
                ['name' => 'prod_2'],
                ['name' => 'prod_3'],
                ['name' => 'prod_4'],
                ['name' => 'prod_5'],
                ['name' => 'prod_6']
            )
            ->create();
    }
}
