<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ward;
use App\Models\Location;

class LocationController extends Controller
{
    public function create()
    {
        $wards = Ward::orderBy('city')->orderBy('ward_no')->get();
        return view('locations.create', compact('wards'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'mode' => 'required|in:manual,ward'
        ]);

        // MODE 1: MANUAL LAT/LNG
        if ($request->mode === 'manual') {

            $request->validate([
                'lat' => 'required|numeric|between:-90,90',
                'lng' => 'required|numeric|between:-180,180',
            ]);

            Location::create([
                'name' => $request->name,
                'lat' => $request->lat,
                'lng' => $request->lng,
                'ward_no' => null,
            ]);
        }


        // MODE 2: WARD BASED
        if ($request->mode === 'ward') {

            $request->validate([
                'ward_no' => 'required|integer',
                'city' => 'required',
            ]);

            $ward = Ward::where('city', $request->city)
                        ->where('ward_no', $request->ward_no)
                        ->first();

            if (!$ward) {
                return back()->withErrors('Ward not found');
            }

            $lat = $ward->lat + (mt_rand(-20, 20) / 10000);
            $lng = $ward->lng + (mt_rand(-20, 20) / 10000);

            Location::create([
                'name' => $request->name,
                'lat' => $lat,
                'lng' => $lng,
                'ward_no' => $ward->ward_no,
            ]);
        }


        return redirect()->back()->with('success', 'Location added successfully');
    }
}
