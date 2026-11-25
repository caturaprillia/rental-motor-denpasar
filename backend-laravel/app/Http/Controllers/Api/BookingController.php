<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Motor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'motor_id' => ['required', 'exists:motors,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'data_consent' => ['required', 'accepted'],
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

        // Cari customer berdasarkan email.
        // Jika belum ada, buat customer baru.
        $customer = Customer::updateOrCreate(
            [
                'email' => $validated['email'],
            ],
            [
                'name' => $validated['name'],
            ]
        );

        // Buat booking awal.
        $booking = Booking::create([
            'booking_code' => 'BKG-' . strtoupper(Str::random(8)),
            'motor_id' => $motor->id,
            'customer_id' => $customer->id,
            'status' => 'pending',
            'data_consent' => true,
            'data_consent_at' => now(),
        ]);

        $booking->load([
            'motor',
            'customer',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat. Silakan lanjutkan diskusi melalui WhatsApp.',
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
