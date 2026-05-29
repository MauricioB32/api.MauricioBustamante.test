<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\State;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         City::create([
            'name' => 'Bogota',
            'state_id' => 2
        ]);
        City::create([
            'name' => 'Medellin',
            'state_id' => 2
        ]);
        City::create([
            'name' => 'Cartagena',
            'state_id' => 1
        ]);
        City::create([
            'name' => 'Pereira',
            'state_id' => 1

        ]);
        City::create([
            'name' => 'Cali',
            'state_id' => 3
        ]);
        City::create([
            'name' => 'Barranquilla',
            'state_id' => 4
        ]);
        City::create([
            'name' => 'Manizales',
            'state_id' => 5
        ]);
        City::create([
            'name' => 'Bucaramanga',
            'state_id' => 10
        ]);
    }
}
