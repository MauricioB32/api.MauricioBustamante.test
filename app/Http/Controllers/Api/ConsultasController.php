<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Graduate;

class ConsultasController extends Controller
{
    public function index()
    {
        return response()->json(
            Graduate::with([
                'city.state.country',
                'areas',
                'titles',
                'companies'
            ])->get()
        );
    }

    public function show(string $id)
    {
        return response()->json(
            Graduate::with([
                'city.state.country',
                'areas',
                'titles',
                'companies'
            ])->find($id)
        );
    }
}