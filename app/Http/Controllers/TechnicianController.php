<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TechnicianProfile;

class TechnicianController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        $technicians = TechnicianProfile::with(['user.reviewsReceived', 'category'])
            ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
            ->when(request('location'), fn($q) => $q->where('location', 'like', '%' . request('location') . '%'))
            ->when(request('min_rate'), fn($q) => $q->where('hourly_rate', '>=', request('min_rate')))
            ->when(request('max_rate'), fn($q) => $q->where('hourly_rate', '<=', request('max_rate')))
            ->when(!request('show_unavailable'), fn($q) => $q->where('is_available', true))
            ->when(request('sort') === 'rate_asc', fn($q) => $q->orderBy('hourly_rate', 'asc'))
            ->when(request('sort') === 'rate_desc', fn($q) => $q->orderBy('hourly_rate', 'desc'))
            ->when(!request('sort') || request('sort') === 'latest', fn($q) => $q->latest())
            ->paginate(12);

        // Filter by min rating in PHP after eager loading (avg is computed)
        if (request('min_rating')) {
            $minRating = (float) request('min_rating');
            $technicians->setCollection(
                $technicians->getCollection()->filter(
                    fn($t) => ($t->averageRating() ?? 0) >= $minRating
                )->values()
            );
        }

        return view('technicians.index', compact('technicians', 'categories'));
    }

    public function show(TechnicianProfile $technicianProfile)
    {
        $technicianProfile->load(['user', 'category', 'user.reviewsReceived.client']);

        return view('technicians.show', compact('technicianProfile'));
    }
}
