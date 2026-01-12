<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Ward;
use Illuminate\Support\Facades\DB;

class MapController extends Controller
{
    // SHOW MAP
    public function index()
{
    $wards = Ward::orderBy('city')
                 ->orderBy('ward_no')
                 ->get();

    return view('index', compact('wards'));
}

    // FETCH MARKERS
    public function locations()
    {
        return Location::select('name','lat','lng')->get();
    }

    // ADD LOCATION (WARD BASED)
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'city'    => 'required',
            'ward_no' => 'required|integer'
        ]);

        $ward = Ward::where('city', $request->city)
                    ->where('ward_no', $request->ward_no)
                    ->firstOrFail();

        Location::create([
            'name'    => $request->name,
            'ward_no' => $request->ward_no,
            'lat'     => $ward->lat,
            'lng'     => $ward->lng,
        ]);

        return back()->with('success','Location added successfully');
    }

    // UPDATE LOCATION (WHEN WARD CHANGES)
    public function update(Request $request, $id)
    {
        $ward = Ward::where('city', $request->city)
                    ->where('ward_no', $request->ward_no)
                    ->firstOrFail();

        Location::where('id', $id)->update([
            'name'    => $request->name,
            'ward_no' => $request->ward_no,
            'lat'     => $ward->lat,
            'lng'     => $ward->lng,
        ]);

        return back()->with('success','Location updated successfully');
    }

    public function nearbyWards(Request $request)
{
    $lat = $request->lat;
    $lng = $request->lng;
    $radius = $request->radius ?? 5; // KM

    $wards = DB::table('wards')
        ->select(
            'id','ward_no','ward_name','lat','lng',
            DB::raw("
                (6371 * acos(
                    cos(radians($lat))
                    * cos(radians(lat))
                    * cos(radians(lng) - radians($lng))
                    + sin(radians($lat))
                    * sin(radians(lat))
                )) AS distance
            ")
        )
        ->having('distance', '<=', $radius)
        ->orderBy('distance')
        ->get();

    return response()->json($wards);
}

public function nearbyLocations(Request $request)
{
    $lat = $request->lat;
    $lng = $request->lng;
    $radius = $request->radius ?? 10;

    return DB::table('locations')
        ->select(
            'id','name','lat','lng',
            DB::raw("
                (6371 * acos(
                    cos(radians($lat))
                    * cos(radians(lat))
                    * cos(radians(lng) - radians($lng))
                    + sin(radians($lat))
                    * sin(radians(lat))
                )) AS distance
            ")
        )
        ->having('distance','<=',$radius)
        ->orderBy('distance')
        ->get();
}

}
