<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Motor;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $motor = Motor::where('slug', 'honda-scoopy')->first();
        $customer = Customer::where('phone', '081234567890')->first();

        Booking::create([
            'booking_code' => 'BKG-0001',
            'motor_id' => $motor->id,
            'customer_id' => $customer->id,
            'start_date' => '2026-10-05',
            'end_date' => '2026-10-07',
            'duration' => 2,
            'price_per_day' => $motor->price_per_day,
            'total_price' => $motor->price_per_day * 2,
            'status' => 'pending',
            'notes' => 'Customer mengambil motor di area Denpasar.',
        ]);
    }

    public function checkAvailability(Request $request, Motor $motor): JsonResponse
{
    $validated = $request->validate([
        'start_date' => ['required', 'date'],
        'end_date' => ['required', 'date', 'after_or_equal:start_date'],
    ]);

    if (!$motor->status) {
        return response()->json([
            'success' => true,
            'available' => false,
            'message' => 'Motor sedang tidak tersedia.',
        ]);
    }

    $hasConflict = Booking::where('motor_id', $motor->id)
        ->whereIn('status', ['pending', 'confirmed'])
        ->whereDate('start_date', '<=', $validated['end_date'])
        ->whereDate('end_date', '>=', $validated['start_date'])
        ->exists();

    return response()->json([
        'success' => true,
        'available' => !$hasConflict,
        'message' => $hasConflict
            ? 'Motor tidak tersedia pada tanggal tersebut.'
            : 'Motor tersedia pada tanggal tersebut.',
    ]);
}
}