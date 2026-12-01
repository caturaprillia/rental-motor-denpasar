<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Motor;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::with([
            'motor',
            'customer',
        ]);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'booking_code',
                    'like',
                    "%{$search}%"
                );

                $q->orWhereHas('customer', function ($customerQuery) use ($search) {
                    $customerQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });

                $q->orWhereHas('motor', function ($motorQuery) use ($search) {
                    $motorQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%");
                });
            });
        }

        $bookings = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
        ]);
    }


    public function show(Booking $booking): View
    {
        $booking->load([
            'motor',
            'customer',
        ]);

        return view('admin.bookings.show', [
            'booking' => $booking,
        ]);
    }


    public function edit(Booking $booking): View
    {
        $booking->load([
            'motor',
            'customer',
        ]);

        $motors = Motor::orderBy('brand')
            ->orderBy('name')
            ->get();

        return view('admin.bookings.edit', [
            'booking' => $booking,
            'motors' => $motors,
        ]);
    }


    public function update(
        Request $request,
        Booking $booking
    ): RedirectResponse {
        $validated = $request->validate([
            'motor_id' => ['required', 'exists:motors,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'price_per_day' => ['nullable', 'integer', 'min:0'],
            'total_price' => ['nullable', 'integer', 'min:0'],
            'status' => [
                'required',
                'in:pending,confirmed,cancelled,completed',
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $motor = Motor::findOrFail($validated['motor_id']);

        $startDate = !empty($validated['start_date'])
            ? Carbon::parse($validated['start_date'])
            : null;
        $endDate = !empty($validated['end_date'])
            ? Carbon::parse($validated['end_date'])
            : null;

        $duration = $validated['duration'] ?? null;
        if ($duration === null && $startDate && $endDate) {
            $duration = max(1, (int) $startDate->diffInDays($endDate));
        }

        $pricePerDay = $validated['price_per_day'] ?? $motor->price_per_day;

        $totalPrice = $validated['total_price'] ?? null;
        if ($totalPrice === null && $duration !== null && $pricePerDay !== null) {
            $totalPrice = $duration * $pricePerDay;
        }

        if ($booking->customer) {
            $booking->customer->update([
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'] ?? $booking->customer->email,
                'phone' => $validated['customer_phone'] ?? $booking->customer->phone,
            ]);
        }

        $booking->update([
            'motor_id' => $motor->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'duration' => $duration,
            'price_per_day' => $pricePerDay,
            'total_price' => $totalPrice,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with(
                'success',
                'Data booking berhasil diperbarui.'
            );
    }


    public function updateStatus(
        Request $request,
        Booking $booking
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,confirmed,cancelled,completed',
            ],
        ]);

        $booking->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with(
                'success',
                'Status booking berhasil diperbarui.'
            );
    }
}