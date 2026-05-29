<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Title_graduates;
use App\Models\Title;
use App\Models\Graduate;
use Illuminate\Support\Facades\DB;


class Title_graduateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('title_graduates')->insert([

            'title_id' => 1,
            'graduate_id' => 1,
        ]);
        DB::table('title_graduates')->insert([

            'title_id' => 2,
            'graduate_id' => 2,
        ]);
        DB::table('title_graduates')->insert([
            'title_id' => 3,
            'graduate_id' => 3,
        ]);
        DB::table('title_graduates')->insert([
            'title_id' => 4,
            'graduate_id' => 4,
        ]);
        DB::table('title_graduates')->insert([
            'title_id' => 5,
            'graduate_id' => 5,
        ]);
    }
}
