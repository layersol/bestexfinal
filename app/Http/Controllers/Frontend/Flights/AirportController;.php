<?php

namespace App\Http\Controllers\Frontend\Flights;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Airports;

class AirportController extends Controller
{
    public function autocomplete(Request $request)
    {
        $q = trim($request->get('q'));

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $airports = Airports::query()
            ->where(function ($query) use ($q) {
                $query->where('city', 'LIKE', "%{$q}%")
                      ->orWhere('name', 'LIKE', "%{$q}%")
                      ->orWhere('iata', 'LIKE', "%{$q}%");
            })
            ->orderBy('city')
            ->limit(10)
            ->get([
                'city',
                'name',
                'iata'
            ]);

        return response()->json($airports);
    }
}
