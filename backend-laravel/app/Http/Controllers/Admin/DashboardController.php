<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Motor;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Statistik booking
        $totalBookings = Booking::count();

        $pendingBookings = Booking::where('status', 'pending')->count();

        $confirmedBookings = Booking::where('status', 'confirmed')->count();

        $completedBookings = Booking::where('status', 'completed')->count();

        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        // Total motor
        $totalMotors = Motor::count();

        // Booking terbaru
        $recentBookings = Booking::with(['motor', 'customer'])
            ->latest()
            ->take(5)
            ->get();

        // Statistik booking 6 bulan terakhir
        $bookingChart = collect();

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);

            $count = Booking::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $bookingChart->push([
                'month' => $date->translatedFormat('M'),
                'count' => $count,
            ]);
        }

        return view('admin.dashboard', [
            'totalBookings' => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'confirmedBookings' => $confirmedBookings,
            'completedBookings' => $completedBookings,
            'cancelledBookings' => $cancelledBookings,
            'totalMotors' => $totalMotors,
            'recentBookings' => $recentBookings,
            'bookingChart' => $bookingChart,
        ]);
    }
}