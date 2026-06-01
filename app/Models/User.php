<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'avatar', 'is_admin'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function avatarUrl(): string
    {
        return $this->avatar
            ? \Illuminate\Support\Facades\Storage::url($this->avatar)
            : null;
    }

    public function technicianProfile()
    {
        return $this->hasOne(TechnicianProfile::class);
    }

    public function bookingsAsClient()
    {
        return $this->hasMany(Booking::class, 'client_id');
    }

    public function bookingsAsTechnician()
    {
        return $this->hasMany(Booking::class, 'technician_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'technician_id');
    }
}
