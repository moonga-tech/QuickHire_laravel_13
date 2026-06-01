<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class TechnicianProfileController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'location'     => 'required|string|max:255',
            'bio'          => 'nullable|string|max:1000',
            'hourly_rate'  => 'nullable|numeric|min:0',
            'is_available' => 'boolean',
        ]);

        auth()->user()->technicianProfile()->updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'category_id'  => $request->category_id,
                'location'     => $request->location,
                'bio'          => $request->bio,
                'hourly_rate'  => $request->hourly_rate,
                'is_available' => $request->boolean('is_available'),
            ]
        );

        return back()->with('status', 'technician-profile-updated');
    }
}
