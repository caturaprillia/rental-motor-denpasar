<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Motor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'motor_id' => ['required', 'exists:motors,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string'],
        ]);

        $motor = Motor::where('id', $validated['motor_id'])
            ->where('status', true)
            ->first();

        if (!$motor) {
            return response()->json([
                'success' => false,
                'message' => 'Motor tidak tersedia.',
            ], 404);
        }

        $hasConflict = Booking::where('motor_id', $motor->id)
    ->whereIn('status', ['pending', 'confirmed'])
    ->whereDate('start_date', '<=', $validated['end_date'])
    ->whereDate('end_date', '>=', $validated['start_date'])
    ->exists();

if ($hasConflict) {
    return response()->json([
        'success' => false,
        'message' => 'Motor sudah dibooking pada tanggal tersebut.',
    ], 409);
}

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        $duration = $startDate->diffInDays($endDate);

        if ($duration < 1) {
            $duration = 1;
        }

        $customer = Customer::updateOrCreate(
            [
                'phone' => $validated['phone'],
            ],
            [
                'name' => $validated['name'],
                'id_number' => $validated['id_number'] ?? null,
            ]
        );

        $totalPrice = $motor->price_per_day * $duration;

        $booking = Booking::create([
            'booking_code' => 'BKG-' . strtoupper(Str::random(8)),
            'motor_id' => $motor->id,
            'customer_id' => $customer->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'duration' => $duration,
            'price_per_day' => $motor->price_per_day,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        $booking->load([
            'motor',
            'customer',
        ]);

                return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat.',
            'data' => $booking,
        ], 201);
    }

    public function checkAvailability(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $motor = Motor::where('slug', $slug)
            ->where('status', true)
            ->first();

        if (!$motor) {
            return response()->json([
                'success' => false,
                'available' => false,
                'message' => 'Motor tidak ditemukan atau tidak tersedia.',
            ], 404);
        }

        $hasConflict = Booking::where('motor_id', $motor->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($hasConflict) {
            return response()->json([
                'success' => true,
                'available' => false,
                'message' => 'Motor sudah dibooking pada tanggal tersebut.',
            ]);
        }

        return response()->json([
            'success' => true,
            'available' => true,
            'message' => 'Motor tersedia pada tanggal tersebut.',
        ]);
    }
}