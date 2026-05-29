<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CountrySeeder::class,
            StateSeeder::class,
            CitySeeder::class,
            GraduateSeeder::class,
            CompanySeeder::class,
            TitleSeeder::class,
            AreaSeeder::class,
            Area_graduateSeeder::class,
            Company_graduateSeeder::class,
            Title_graduateSeeder::class,
        ]);
    }
}
