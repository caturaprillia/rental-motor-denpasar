@extends('admin.layouts.app')

@section('title', 'Detail Booking')

@section('page-title', 'Detail Booking')

@section('content')

    {{-- Back --}}
    <div class="mb-6">

        <a
            href="{{ route('admin.bookings.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600"
        >
            ← Kembali ke Booking
        </a>

    </div>


    {{-- Success Message --}}
    @if (session('success'))

        <div class="mb-6 rounded-xl border border-green-100 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Header --}}
    <div class="mb-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <p class="text-sm text-gray-500">
                    Kode Booking
                </p>

                <h1 class="mt-1 text-2xl font-bold text-blue-700">
                    {{ $booking->booking_code }}
                </h1>

            </div>


            <div class="flex flex-wrap items-center gap-3">

                @if ($booking->status === 'pending')

                    <span class="inline-flex rounded-full bg-orange-50 px-4 py-2 text-sm font-semibold text-orange-600">
                        Pending
                    </span>

                @elseif ($booking->status === 'confirmed')

                    <span class="inline-flex rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-green-600">
                        Confirmed
                    </span>

                @elseif ($booking->status === 'completed')

                    <span class="inline-flex rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-600">
                        Completed
                    </span>

                @else

                    <span class="inline-flex rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-600">
                        Cancelled
                    </span>

                @endif

                <a
                    href="{{ route('admin.bookings.edit', $booking) }}"
                    class="inline-flex items-center rounded-xl bg-orange-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-orange-600"
                >
                    Edit Booking
                </a>

            </div>

        </div>

    </div>


    {{-- Main Grid --}}
    <div class="grid gap-6 lg:grid-cols-3">


        {{-- Customer --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-gray-900">
                Data Customer
            </h2>

            <div class="mt-6 space-y-5">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Nama
                    </p>

                    <p class="mt-1 font-medium text-gray-900">
                        {{ $booking->customer->name }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        WhatsApp
                    </p>

                    <p class="mt-1 font-medium text-gray-900">
                        {{ $booking->customer->phone }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Nomor Identitas
                    </p>

                    <p class="mt-1 font-medium text-gray-900">
                        {{ $booking->customer->id_number ?? '-' }}
                    </p>
                </div>

            </div>

        </div>


        {{-- Motor --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-gray-900">
                Data Motor
            </h2>

            <div class="mt-6 space-y-5">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Motor
                    </p>

                    <p class="mt-1 font-medium text-gray-900">
                        {{ $booking->motor->brand }}
                        {{ $booking->motor->name }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Spesifikasi
                    </p>

                    <p class="mt-1 font-medium text-gray-900">
                        {{ $booking->motor->cc }}cc
                        ·
                        {{ $booking->motor->transmission }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Harga per Hari
                    </p>

                    <p class="mt-1 font-semibold text-blue-700">
                        Rp{{ number_format($booking->price_per_day, 0, ',', '.') }}
                    </p>
                </div>

            </div>

        </div>


        {{-- Rental --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-gray-900">
                Detail Rental
            </h2>

            <div class="mt-6 space-y-5">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Mulai
                    </p>

                    <p class="mt-1 font-medium text-gray-900">
                        {{ $booking->start_date?->format('d M Y') ?? 'Belum ditentukan' }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Selesai
                    </p>

                    <p class="mt-1 font-medium text-gray-900">
                        {{ $booking->end_date?->format('d M Y') ?? 'Belum ditentukan' }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Durasi
                    </p>

                    <p class="mt-1 font-medium text-gray-900">
                        {{ $booking->duration !== null ? $booking->duration . ' hari' : '-' }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Total
                    </p>

                    <p class="mt-1 text-xl font-bold text-blue-700">
                        {{ $booking->total_price !== null ? 'Rp' . number_format($booking->total_price, 0, ',', '.') : '-' }}
                    </p>
                </div>

            </div>

        </div>

    </div>


    {{-- Notes --}}
    @if ($booking->notes)

        <div class="mt-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-gray-900">
                Catatan
            </h2>

            <p class="mt-3 text-sm leading-6 text-gray-600">
                {{ $booking->notes }}
            </p>

        </div>

    @endif


    {{-- Update Status --}}
    <div class="mt-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

        <div class="mb-5">

            <h2 class="text-lg font-bold text-gray-900">
                Update Status Booking
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Ubah status booking sesuai proses rental.
            </p>

        </div>


        <form
            action="{{ route('admin.bookings.status', $booking) }}"
            method="POST"
            class="flex flex-col gap-4 sm:flex-row sm:items-end"
        >

            @csrf
            @method('PATCH')

            <div class="w-full sm:max-w-xs">

                <label
                    for="status"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                    <option
                        value="pending"
                        @selected($booking->status === 'pending')
                    >
                        Pending
                    </option>

                    <option
                        value="confirmed"
                        @selected($booking->status === 'confirmed')
                    >
                        Confirmed
                    </option>

                    <option
                        value="completed"
                        @selected($booking->status === 'completed')
                    >
                        Completed
                    </option>

                    <option
                        value="cancelled"
                        @selected($booking->status === 'cancelled')
                    >
                        Cancelled
                    </option>

                </select>

            </div>


            <button
                type="submit"
                class="rounded-xl bg-orange-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-600"
            >
                Simpan Status
            </button>

        </form>

    </div>

@endsection