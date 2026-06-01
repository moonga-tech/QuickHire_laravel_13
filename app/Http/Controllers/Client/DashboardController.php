<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'pending'   => \App\Models\Booking::where('client_id', $user->id)->where('status', 'pending')->count(),
            'accepted'  => \App\Models\Booking::where('client_id', $user->id)->where('status', 'accepted')->count(),
            'completed' => \App\Models\Booking::where('client_id', $user->id)->where('status', 'completed')->count(),
        ];

        $recentBookings = \App\Models\Booking::where('client_id', $user->id)
            ->with('technician')->latest()->take(5)->get();

        return view('client.dashboard', compact('stats', 'recentBookings'));
    }
}
