<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Sequence;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Status::factory()
            ->count(5)
            ->sequence(
                ['name' => 'new'],
                ['name' => 'confirmed'],
                ['name' => 'processing'],
                ['name' => 'shipped'],
                ['name' => 'completed']
            )
            ->create();
    }
}
