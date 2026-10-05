<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Booking::with([
            'motor',
            'customer',
        ]);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('motor', function ($motorQuery) use ($search) {
                        $motorQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $bookings,
        ]);
    }

    public function show(Booking $booking): JsonResponse
    {
        $booking->load([
            'motor',
            'customer',
        ]);

        return response()->json([
            'success' => true,
            'data' => $booking,
        ]);
    }

    public function updateStatus(
        Request $request,
        Booking $booking
    ): JsonResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,confirmed,cancelled,completed',
            ],
        ]);

        $booking->update([
            'status' => $validated['status'],
        ]);

        $booking->load([
            'motor',
            'customer',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status booking berhasil diperbarui.',
            'data' => $booking,
        ]);
    }
}