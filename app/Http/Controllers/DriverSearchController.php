<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DriverSearchController extends Controller
{
    public function nearest(Request $request)
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $lat = (float) $validated['lat'];
        $lng = (float) $validated['lng'];
        $limit = (int) ($validated['limit'] ?? 5);

        // Earth radius in KM
        $earthRadius = 6371;

        $drivers = User::query()
            ->where('is_available', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select([
                'id',
                'name',
                'latitude',
                'longitude',
                'is_available',
            ])
            ->selectRaw(
                "(
                    ? * acos(
                        cos(radians(?)) * cos(radians(latitude)) *
                        cos(radians(longitude) - radians(?)) +
                        sin(radians(?)) * sin(radians(latitude))
                    )
                ) as distance_km",
                [$earthRadius, $lat, $lng, $lat]
            )
            ->orderBy('distance_km')
            ->limit($limit)
            ->get();

        return response()->json([
            'origin' => ['lat' => $lat, 'lng' => $lng],
            'count' => $drivers->count(),
            'drivers' => $drivers,
        ]);
    }
}