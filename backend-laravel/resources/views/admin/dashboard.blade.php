@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard')

@section('content')

    {{-- =========================================================
        WELCOME
    ========================================================== --}}
    <div class="mb-8">
        <div class="rounded-2xl bg-blue-600 p-6 text-white shadow-sm sm:p-8">

            <p class="text-sm font-medium text-blue-100">
                Selamat datang kembali 👋
            </p>

            <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
                Dashboard Admin Rental Motor
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-6 text-blue-100">
                Pantau booking, data motor, dan aktivitas rental
                melalui dashboard ini.
            </p>

        </div>
    </div>


    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Booking --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Total Booking
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-gray-900">
                        {{ $totalBookings }}
                    </h3>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <rect width="18" height="18" x="3" y="4" rx="2"/>
                        <path d="M16 2v4"/>
                        <path d="M8 2v4"/>
                        <path d="M3 10h18"/>
                        <path d="M8 14h.01"/>
                        <path d="M12 14h.01"/>
                        <path d="M16 14h.01"/>
                        <path d="M8 18h.01"/>
                        <path d="M12 18h.01"/>
                    </svg>
                </div>

            </div>

            <p class="mt-4 text-xs text-gray-500">
                Semua booking
            </p>
        </div>


        {{-- Pending --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Pending
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-gray-900">
                        {{ $pendingBookings }}
                    </h3>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="12" cy="12" r="9"/>
                        <polyline points="12 7 12 12 15 14"/>
                    </svg>
                </div>

            </div>

            <p class="mt-4 text-xs text-gray-500">
                Menunggu konfirmasi
            </p>
        </div>


        {{-- Confirmed --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Confirmed
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-gray-900">
                        {{ $confirmedBookings }}
                    </h3>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>

            </div>

            <p class="mt-4 text-xs text-gray-500">
                Booking dikonfirmasi
            </p>
        </div>


        {{-- Completed --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Completed
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-gray-900">
                        {{ $completedBookings }}
                    </h3>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                </div>

            </div>

            <p class="mt-4 text-xs text-gray-500">
                Rental selesai
            </p>
        </div>

    </div>


    {{-- =========================================================
        CHART + STATUS
    ========================================================== --}}
    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Booking Chart --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm xl:col-span-2">

            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Statistik Booking
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Jumlah booking dalam 6 bulan terakhir
                </p>
            </div>

            <div class="mt-6 h-80">
                <canvas id="bookingChart"></canvas>
            </div>

        </div>


        {{-- Status Booking --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Status Booking
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan status booking saat ini
                </p>
            </div>

            <div class="mt-6 space-y-5">

                {{-- Pending --}}
                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">
                        <span class="h-3 w-3 rounded-full bg-orange-400"></span>

                        <span class="text-sm text-gray-600">
                            Pending
                        </span>
                    </div>

                    <span class="font-semibold text-gray-900">
                        {{ $pendingBookings }}
                    </span>

                </div>


                {{-- Confirmed --}}
                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">
                        <span class="h-3 w-3 rounded-full bg-blue-500"></span>

                        <span class="text-sm text-gray-600">
                            Confirmed
                        </span>
                    </div>

                    <span class="font-semibold text-gray-900">
                        {{ $confirmedBookings }}
                    </span>

                </div>


                {{-- Completed --}}
                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">
                        <span class="h-3 w-3 rounded-full bg-green-500"></span>

                        <span class="text-sm text-gray-600">
                            Completed
                        </span>
                    </div>

                    <span class="font-semibold text-gray-900">
                        {{ $completedBookings }}
                    </span>

                </div>


                {{-- Cancelled --}}
                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">
                        <span class="h-3 w-3 rounded-full bg-red-500"></span>

                        <span class="text-sm text-gray-600">
                            Cancelled
                        </span>
                    </div>

                    <span class="font-semibold text-gray-900">
                        {{ $cancelledBookings }}
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
        QUICK ACTIONS
    ========================================================== --}}
    <div class="mt-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-900">
                Quick Actions
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Akses fitur admin yang sering digunakan.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">

            {{-- Kelola Booking --}}
            <a
                href="{{ route('admin.bookings.index') }}"
                class="group rounded-xl border border-gray-100 p-5 transition hover:border-blue-200 hover:bg-blue-50"
            >
                <div class="flex items-center gap-4">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 group-hover:bg-white">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="text-blue-600"
                        >
                            <rect width="18" height="18" x="3" y="4" rx="2"/>
                            <path d="M16 2v4"/>
                            <path d="M8 2v4"/>
                            <path d="M3 10h18"/>
                            <path d="M8 14h.01"/>
                            <path d="M12 14h.01"/>
                            <path d="M16 14h.01"/>
                            <path d="M8 18h.01"/>
                        </svg>

                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-900">
                            Kelola Booking
                        </h3>

                        <p class="mt-1 text-xs text-gray-500">
                            Lihat dan ubah status booking.
                        </p>
                    </div>

                </div>
            </a>


            {{-- Kelola Motor --}}
            <a
                href="{{ route('admin.motors.index') }}"
                class="group rounded-xl border border-gray-100 p-5 transition hover:border-blue-200 hover:bg-blue-50"
            >
                <div class="flex items-center gap-4">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 group-hover:bg-white">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="text-blue-600"
                        >
                            <circle cx="5.5" cy="17.5" r="3.5"/>
                            <circle cx="18.5" cy="17.5" r="3.5"/>
                            <path d="M15 6h-3l-4 7h7l-2-4h3"/>
                            <path d="M5.5 17.5 9 10"/>
                            <path d="M18.5 17.5 15 13"/>
                        </svg>

                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-900">
                            Kelola Motor
                        </h3>

                        <p class="mt-1 text-xs text-gray-500">
                            Tambah dan edit data motor.
                        </p>
                    </div>

                </div>
            </a>

        </div>

    </div>


    {{-- =========================================================
        RECENT BOOKINGS
    ========================================================== --}}
    <div class="mt-8 rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="flex flex-col gap-4 border-b border-gray-100 p-6 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Booking Terbaru
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Lima booking terakhir yang masuk.
                </p>
            </div>

            <a
                href="{{ route('admin.bookings.index') }}"
                class="text-sm font-semibold text-blue-600 hover:text-blue-700"
            >
                Lihat semua →
            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full min-w-[700px]">

                <thead class="bg-gray-50">

                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">

                        <th class="px-6 py-4">
                            Kode Booking
                        </th>

                        <th class="px-6 py-4">
                            Customer
                        </th>

                        <th class="px-6 py-4">
                            Motor
                        </th>

                        <th class="px-6 py-4">
                            Tanggal
                        </th>

                        <th class="px-6 py-4">
                            Total
                        </th>

                        <th class="px-6 py-4">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($recentBookings as $booking)

                        <tr class="text-sm">

                            <td class="px-6 py-4 font-semibold text-blue-700">
                                {{ $booking->booking_code }}
                            </td>


                            <td class="px-6 py-4">

                                <p class="font-medium text-gray-900">
                                    {{ $booking->customer?->name ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $booking->customer?->phone ?: ($booking->customer?->email ?? '-') }}
                                </p>

                            </td>


                            <td class="px-6 py-4 text-gray-600">
                                {{ $booking->motor?->brand }}
                                {{ $booking->motor?->name ?? '-' }}
                            </td>


                            <td class="px-6 py-4 text-gray-600">

                                @if ($booking->start_date && $booking->end_date)
                                    <p>
                                        {{ $booking->start_date->format('d M Y') }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        s/d {{ $booking->end_date->format('d M Y') }}
                                    </p>
                                @else
                                    <p class="text-xs text-gray-400">
                                        Belum ditentukan
                                    </p>
                                @endif

                            </td>


                            <td class="px-6 py-4 font-semibold text-gray-900">
                                {{ $booking->total_price !== null ? 'Rp' . number_format($booking->total_price, 0, ',', '.') : '-' }}
                            </td>


                            <td class="px-6 py-4">

                                @if ($booking->status === 'pending')

                                    <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-600">
                                        Pending
                                    </span>

                                @elseif ($booking->status === 'confirmed')

                                    <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                                        Confirmed
                                    </span>

                                @elseif ($booking->status === 'completed')

                                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                                        Completed
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                                        Cancelled
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="6"
                                class="px-6 py-12 text-center text-sm text-gray-500"
                            >
                                Belum ada booking.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- Chart Data --}}
    <script>
        window.bookingChartData = @json($bookingChart);
    </script>

@endsection