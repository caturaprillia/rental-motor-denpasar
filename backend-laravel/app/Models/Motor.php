<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'name',
        'slug',
        'cc',
        'transmission',
        'capacity',
        'price_per_day',
        'image',
        'description',
        'description_en',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'price_per_day' => 'integer',
        'cc' => 'integer',
        'capacity' => 'integer',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}