<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'motor_id',
        'customer_id',
        'start_date',
        'end_date',
        'duration',
        'price_per_day',
        'total_price',
        'status',
        'notes',
        'data_consent',
        'data_consent_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'duration' => 'integer',
        'price_per_day' => 'integer',
        'total_price' => 'integer',
        'data_consent' => 'boolean',
        'data_consent_at' => 'datetime',
    ];

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
