<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Sequence;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::factory()
            ->count(3)
            ->sequence(
                ['name' => 'cat_one'],
                ['name' => 'cat_two'],
                ['name' => 'cat_three']
            )
            ->create();
    }
}
