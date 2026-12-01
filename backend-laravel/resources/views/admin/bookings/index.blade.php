@extends('admin.layouts.app')

@section('title', 'Booking')

@section('page-title', 'Booking')

@section('content')

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Daftar Booking
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola seluruh booking rental motor.
            </p>
        </div>

    </div>


    {{-- Filter & Search --}}
    <div class="mb-6 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

        <form
            action="{{ route('admin.bookings.index') }}"
            method="GET"
            class="grid gap-4 md:grid-cols-3"
        >

            {{-- Search --}}
            <div class="md:col-span-2">

                <label
                    for="search"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    Cari Booking
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Kode booking, nama customer, nomor WhatsApp, atau motor..."
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

            </div>


            {{-- Status --}}
            <div>

                <label
                    for="status"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="pending"
                        @selected(request('status') === 'pending')
                    >
                        Pending
                    </option>

                    <option
                        value="confirmed"
                        @selected(request('status') === 'confirmed')
                    >
                        Confirmed
                    </option>

                    <option
                        value="completed"
                        @selected(request('status') === 'completed')
                    >
                        Completed
                    </option>

                    <option
                        value="cancelled"
                        @selected(request('status') === 'cancelled')
                    >
                        Cancelled
                    </option>

                </select>

            </div>


            {{-- Button --}}
            <div class="md:col-span-3 flex gap-3">

                <button
                    type="submit"
                    class="rounded-xl bg-orange-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-600"
                >
                    Cari Booking
                </button>

                <a
                    href="{{ route('admin.bookings.index') }}"
                    class="rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                >
                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- Booking Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px]">

                <thead class="bg-gray-50">

                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">

                        <th class="px-6 py-4">
                            Booking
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

                        <th class="px-6 py-4">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($bookings as $booking)

                        <tr class="text-sm transition hover:bg-gray-50">

                            {{-- Booking --}}
                            <td class="px-6 py-4">

                                <p class="font-semibold text-blue-700">
                                    {{ $booking->booking_code }}
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $booking->created_at?->format('d M Y H:i') ?? '-' }}
                                </p>

                            </td>


                            {{-- Customer --}}
                            <td class="px-6 py-4">

                                <p class="font-medium text-gray-900">
                                    {{ $booking->customer?->name ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $booking->customer?->phone ?: ($booking->customer?->email ?? '-') }}
                                </p>

                            </td>


                            {{-- Motor --}}
                            <td class="px-6 py-4">

                                <p class="font-medium text-gray-900">
                                    {{ $booking->motor?->brand }}
                                    {{ $booking->motor?->name ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $booking->motor?->cc }}cc
                                    ·
                                    {{ $booking->motor?->transmission }}
                                </p>

                            </td>


                            {{-- Tanggal --}}
                            <td class="px-6 py-4">

                                @if ($booking->start_date && $booking->end_date)
                                    <p class="text-gray-700">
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


                            {{-- Total --}}
                            <td class="px-6 py-4">

                                <p class="font-semibold text-gray-900">
                                    {{ $booking->total_price !== null ? 'Rp' . number_format($booking->total_price, 0, ',', '.') : '-' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $booking->duration !== null ? $booking->duration . ' hari' : '-' }}
                                </p>

                            </td>


                            {{-- Status --}}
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


                            {{-- Aksi --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center gap-2">
                                    <a
                                        href="{{ route('admin.bookings.show', $booking) }}"
                                        class="inline-flex rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('admin.bookings.edit', $booking) }}"
                                        class="inline-flex rounded-lg bg-orange-50 px-3 py-2 text-xs font-semibold text-orange-600 transition hover:bg-orange-100"
                                    >
                                        Edit
                                    </a>
                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-6 py-12 text-center"
                            >

                                <p class="text-sm font-medium text-gray-700">
                                    Tidak ada booking ditemukan.
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    Coba ubah kata pencarian atau filter status.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if ($bookings->hasPages())

            <div class="border-t border-gray-100 px-6 py-4">

                {{ $bookings->links() }}

            </div>

        @endif

    </div>

@endsection