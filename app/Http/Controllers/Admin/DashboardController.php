<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'       => User::count(),
            'technicians' => User::where('role', 'technician')->count(),
            'clients'     => User::where('role', 'client')->count(),
            'bookings'    => Booking::count(),
            'pending'     => Booking::where('status', 'pending')->count(),
            'completed'   => Booking::where('status', 'completed')->count(),
            'categories'  => Category::count(),
        ];

        $recentBookings = Booking::with(['client', 'technician'])->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}
