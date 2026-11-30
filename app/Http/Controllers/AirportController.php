<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use Illuminate\Http\Request;

class AirportController extends Controller
{
    public function get()
    {
        $Airport = Airport::all();
        return response()->json($Airport);

    }

    public function store()
    {
        $Airport = Airport::create(\request()->());
        return response()->json($Airport);
    }
}
