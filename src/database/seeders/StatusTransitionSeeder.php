<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusTransitionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('status_transitions')->insert([
            ['from_id' => 1, 'to_id' => 2],
            ['from_id' => 2, 'to_id' => 3],
            ['from_id' => 3, 'to_id' => 4],
            ['from_id' => 4, 'to_id' => 5],
            ['from_id' => 1, 'to_id' => 5],
            ['from_id' => 2, 'to_id' => 5]
        ]);
    }
}
