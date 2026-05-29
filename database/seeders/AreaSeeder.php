<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Area;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Area::create([
            'name_area' => 'area 1',
        ]);
        Area::create([
            'name_area' => 'area 2',
        ]);
        Area::create([
            'name_area' => 'area 3',
        ]);
        Area::create([
            'name_area' => 'area 4',
        ]);
        Area::create([
            'name_area' => 'area 5',
        ]);
            Area::create([
                'name_area' => 'area 6',
            ]);
            Area::create([
                'name_area' => 'area 7',    
            ]);
    }
}
