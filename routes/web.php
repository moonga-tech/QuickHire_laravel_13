<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\TechnicianProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = \App\Models\Category::withCount('technicianProfiles')->get();
    return view('welcome', compact('categories'));
});

// Technicians (public)
Route::get('/technicians', [TechnicianController::class, 'index'])->name('technicians.index');
Route::get('/technicians/{technicianProfile}', [TechnicianController::class, 'show'])->name('technicians.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->isTechnician()) {
            $stats = [
                'pending'   => \App\Models\Booking::where('technician_id', $user->id)->where('status', 'pending')->count(),
                'accepted'  => \App\Models\Booking::where('technician_id', $user->id)->where('status', 'accepted')->count(),
                'completed' => \App\Models\Booking::where('technician_id', $user->id)->where('status', 'completed')->count(),
                'reviews'   => $user->reviewsReceived()->count(),
                'rating'    => round($user->reviewsReceived()->avg('rating'), 1),
            ];
            $recentBookings = \App\Models\Booking::where('technician_id', $user->id)
                ->with('client')->latest()->take(5)->get();
        } else {
            $stats = [
                'pending'   => \App\Models\Booking::where('client_id', $user->id)->where('status', 'pending')->count(),
                'accepted'  => \App\Models\Booking::where('client_id', $user->id)->where('status', 'accepted')->count(),
                'completed' => \App\Models\Booking::where('client_id', $user->id)->where('status', 'completed')->count(),
            ];
            $recentBookings = \App\Models\Booking::where('client_id', $user->id)
                ->with('technician')->latest()->take(5)->get();
        }

        return view('dashboard', compact('stats', 'recentBookings'));
    })->name('dashboard');

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/technicians/{technicianProfile}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');

    // Reviews
    Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->name('reviews.store');

    // Messages
    Route::get('/bookings/{booking}/messages', [\App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/bookings/{booking}/messages', [\App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');
    Route::get('/api/bookings/{booking}/messages', [\App\Http\Controllers\MessageController::class, 'getMessages'])->name('messages.get');

    // Notifications
    Route::get('/notifications', function () {
        $notifications = auth()->user()->notifications()->latest()->take(20)->get();
        auth()->user()->unreadNotifications->markAsRead();
        return view('notifications.index', compact('notifications'));
    })->name('notifications.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/technician', [TechnicianProfileController::class, 'update'])->name('technician-profile.update');
});

require __DIR__.'/auth.php';

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/toggle-admin', [\App\Http\Controllers\Admin\UserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::get('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::delete('/bookings/{booking}', [\App\Http\Controllers\Admin\BookingController::class, 'destroy'])->name('bookings.destroy');
});

// Technician dashboard & area
Route::middleware(['auth', 'role:technician'])->prefix('technician')->name('technician.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Technician\DashboardController::class, 'index'])->name('dashboard');
    // additional technician-only routes can go here
});

// Client dashboard & area
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Client\DashboardController::class, 'index'])->name('dashboard');
    // additional client-only routes can go here
});
