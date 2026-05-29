<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\Country;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        State::create([
            'name' => 'Departamento 1',
            'country_id' => 2
        ]);
        State::create([
            'name' => 'Departamento 2',
            'country_id' => 2
        ]);
        State::create([
            'name' => 'Departamento 3',
            'country_id' => 1
        ]);
        State::create([
            'name' => 'Departamento 4',
            'country_id' => 1

        ]);
        State::create([
            'name' => 'Departamento 5',
            'country_id' => 3
        ]);
        State::create([
            'name' => 'Departamento 6',
            'country_id' => 4
        ]);
        State::create([
            'name' => 'Departamento 7',
            'country_id' => 5
        ]);
        State::create([
            'name' => 'Departamento 8',
            'country_id' => 6
        ]);
        State::create([
            'name' => 'Departamento 9',
            'country_id' => 7
        ]);
        State::create([
            'name' => 'Departamento 10',
            'country_id' => 7
        ]);
        State::create([
            'name' => 'Departamento 11',
            'country_id' => 2
        ]);
        State::create([
            'name' => 'Departamento 12',
            'country_id' => 8

        ]);
        State::create([
            'name' => 'Departamento 13',
            'country_id' => 4
        ]);
        State::create([
            'name' => 'Departamento 14',
            'country_id' => 8
        ]);
        State::create([
            'name' => 'Departamento 15',
            'country_id' => 5
        ]);
        State::create([
            'name' => 'Departamento 16',
            'country_id' => 5
        ]);
    }
}
