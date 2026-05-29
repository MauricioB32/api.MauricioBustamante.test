<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Country::create([
            'name' => 'Estados Unidos'
        ]);
        Country::create([
            'name' => 'Ecuador'
        ]);
        Country::create([
            'name' => 'China'
        ]);
        Country::create([
            'name' => 'Peru'
        ]);
        Country::create([
            'name' => 'Chile'
        ]);
        Country::create([
            'name' => 'Venezuela'
        ]);
        Country::create([
            'name' => 'España'
        ]);
        Country::create([
            'name' => 'Colombia'
        ]);

    }
}
