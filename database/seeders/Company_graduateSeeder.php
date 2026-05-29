<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company_graduate;
use App\Models\Company;
use App\Models\Graduate;

class Company_graduateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company_graduate::create([
            'area_company' => 'aseo',
            'company_id' => 1,
            'graduate_id' => 1,
        ]);
        Company_graduate::create([
            'area_company' => 'mantenimiento',
            'company_id' => 2,
            'graduate_id' => 2,
        ]);
        Company_graduate::create([
            'area_company' => 'administracion',
            'company_id' => 3,
            'graduate_id' => 3,
        ]);
        Company_graduate::create([
            'area_company' => 'logistica',
            'company_id' => 4,
            'graduate_id' => 4,
        ]);
        Company_graduate::create([
            'area_company' => 'produccion',
            'company_id' => 5,
            'graduate_id' => 5,
        ]);
    }
}
