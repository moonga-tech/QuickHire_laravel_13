<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'pending'   => \App\Models\Booking::where('technician_id', $user->id)->where('status', 'pending')->count(),
            'accepted'  => \App\Models\Booking::where('technician_id', $user->id)->where('status', 'accepted')->count(),
            'completed' => \App\Models\Booking::where('technician_id', $user->id)->where('status', 'completed')->count(),
            'reviews'   => $user->reviewsReceived()->count(),
            'rating'    => round($user->reviewsReceived()->avg('rating'), 1),
        ];

        $recentBookings = \App\Models\Booking::where('technician_id', $user->id)
            ->with('client')->latest()->take(5)->get();

        return view('technician.dashboard', compact('stats', 'recentBookings'));
    }
}
