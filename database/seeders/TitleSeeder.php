<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Title;

class TitleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Title::create([
            'name_title' => 'Titulo 1',
        ]);
        Title::create([
            'name_title' => 'Titulo 2',
        ]);
        Title::create([
            'name_title' => 'Titulo 3',
        ]);
        Title::create([
            'name_title' => 'Titulo 4',
        ]);
        Title::create([
            'name_title' => 'Titulo 5',
        ]);
            Title::create([
                'name_title' => 'Titulo 6',
            ]);
            Title::create([
                'name_title' => 'Titulo 7',
            ]);
    }
}
