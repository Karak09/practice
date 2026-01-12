<?php

namespace App\Http\Controllers;

use App\Models\Location;

class MapController extends Controller
{
    public function index()
    {
        return view('map');
    }

    public function locations()
    {
        return Location::select('name','lat','lng')->get();
    }
}
