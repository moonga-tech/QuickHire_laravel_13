<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TechnicianProfile extends Model
{
    protected $fillable = ['user_id', 'category_id', 'bio', 'location', 'hourly_rate', 'is_available'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function averageRating()
    {
        return $this->user->reviewsReceived()->avg('rating');
    }
}
