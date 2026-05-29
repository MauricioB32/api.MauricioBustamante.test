<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\Graduate;
use App\Models\Area_graduates;
use Illuminate\Support\Facades\DB;

class Area_graduateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('area_graduates')->insert([
            'area_id' => 1,
            'graduate_id' => 1,
        ]);
        DB::table('area_graduates')->insert([
            'area_id' => 2,
            'graduate_id' => 2,
        ]);
        DB::table('area_graduates')->insert([
            'area_id' => 3,
            'graduate_id' => 3,
        ]);
        DB::table('area_graduates')->insert([
            'area_id' => 4,
            'graduate_id' => 4,
        ]);
        DB::table('area_graduates')->insert([
            'area_id' => 5,
            'graduate_id' => 5,
        ]);
    }
}
