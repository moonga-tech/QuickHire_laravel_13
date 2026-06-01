<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\TechnicianProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $categories = Category::all();
        return view('auth.register', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'in:client,technician'],
            'phone'    => ['nullable', 'string', 'max:20'],
            // technician fields
            'category_id'  => ['required_if:role,technician', 'exists:categories,id'],
            'location'     => ['required_if:role,technician', 'string', 'max:255'],
            'bio'          => ['nullable', 'string', 'max:1000'],
            'hourly_rate'  => ['nullable', 'numeric', 'min:0'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'phone'    => $request->phone,
        ]);

        if ($request->role === 'technician') {
            TechnicianProfile::create([
                'user_id'     => $user->id,
                'category_id' => $request->category_id,
                'location'    => $request->location,
                'bio'         => $request->bio,
                'hourly_rate' => $request->hourly_rate,
                'is_available'=> true,
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
