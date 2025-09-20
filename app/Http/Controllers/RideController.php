<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RideController extends Controller
{
    public function requestRide(Request $request)
    {
        $data = $request->validate([
            'pickup_location_id' => 'required|exists:locations,id',
            'dropoff_location_id' => 'required|exists:locations,id',
        ]);

        $ride = Ride::create([
            'user_id' => Auth::id(),
            'pickup_location_id' => $data['pickup_location_id'],
            'dropoff_location_id' => $data['dropoff_location_id'],
            'status' => 'pending',
        ]);

        return response()->json($ride, 201);
    }

    public function acceptRide(Ride $ride)
    {
        $ride->update([
            'driver_id' => Auth::user()->driver->id,
            'status' => 'ongoing',
            'started_at' => now(),
        ]);

        return response()->json($ride);
    }

    public function completeRide(Ride $ride)
    {
        $ride->update([
            'status' => 'completed',
            'ended_at' => now(),
            'fare' => rand(10, 50), // simple demo fare
        ]);

        return response()->json($ride);
    }
}

?>
