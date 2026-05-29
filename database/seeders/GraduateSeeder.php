<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Graduate;
use App\Models\City;

class GraduateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Graduate::create([
            'name' => 'Martin',
            'email' => 'a@example.com',
            'city_id' => 2
        ]);
        Graduate::create([
            'name' => 'Ana',
            'email' => 'd@example.com',
            'city_id' => 1
        ]);
       Graduate::create([
            'name' => 'Sofia',
            'email' => 'c@example.com',
            'city_id' => 3
        ]);
        Graduate::create([
            'name' => 'Juan',
            'email' => 'b@example.com',
            'city_id' => 4
        ]);
            Graduate::create([
                'name' => 'Maria',
                'email' => 'e@example.com',
                'city_id' => 5
            ]);
    }
}
