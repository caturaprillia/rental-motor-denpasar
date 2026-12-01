@extends('admin.layouts.app')

@section('title', 'Edit Booking')

@section('page-title', 'Edit Booking')

@section('content')

    <div class="mb-6">
        <a
            href="{{ route('admin.bookings.show', $booking) }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600"
        >
            ← Kembali ke Detail Booking
        </a>
    </div>

    <div class="mx-auto max-w-4xl">
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        Edit Booking
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Perbarui data penyewa, motor, tanggal sewa, harga, status, dan catatan.
                    </p>
                </div>

                <span class="inline-flex w-fit rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                    {{ $booking->booking_code }}
                </span>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-100 bg-red-50 p-4">
                    <p class="text-sm font-semibold text-red-700">
                        Terdapat kesalahan:
                    </p>
                    <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('admin.bookings.update', $booking) }}"
                method="POST"
                class="space-y-6"
            >
                @csrf
                @method('PUT')

                {{-- Data Penyewa --}}
                <div>
                    <h2 class="mb-4 text-base font-bold text-gray-900">
                        Data Penyewa
                    </h2>

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label for="customer_name" class="mb-2 block text-sm font-medium text-gray-700">
                                Nama Penyewa
                            </label>
                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                value="{{ old('customer_name', $booking->customer?->name) }}"
                                required
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <div>
                            <label for="customer_email" class="mb-2 block text-sm font-medium text-gray-700">
                                Email
                            </label>
                            <input
                                type="email"
                                id="customer_email"
                                name="customer_email"
                                value="{{ old('customer_email', $booking->customer?->email) }}"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <div>
                            <label for="customer_phone" class="mb-2 block text-sm font-medium text-gray-700">
                                Nomor WhatsApp / Telepon
                            </label>
                            <input
                                type="text"
                                id="customer_phone"
                                name="customer_phone"
                                value="{{ old('customer_phone', $booking->customer?->phone) }}"
                                placeholder="Contoh: 085161346696"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>
                    </div>
                </div>

                {{-- Data Motor & Status --}}
                <div class="border-t border-gray-100 pt-6">
                    <h2 class="mb-4 text-base font-bold text-gray-900">
                        Motor & Status
                    </h2>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="motor_id" class="mb-2 block text-sm font-medium text-gray-700">
                                Pilih Motor
                            </label>
                            <select
                                id="motor_id"
                                name="motor_id"
                                required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                                @foreach ($motors as $motor)
                                    <option
                                        value="{{ $motor->id }}"
                                        data-price="{{ $motor->price_per_day }}"
                                        @selected(old('motor_id', $booking->motor_id) == $motor->id)
                                    >
                                        {{ $motor->brand }} {{ $motor->name }} — Rp{{ number_format($motor->price_per_day, 0, ',', '.') }}/hari
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                                Status Booking
                            </label>
                            <select
                                id="status"
                                name="status"
                                required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                                <option value="pending" @selected(old('status', $booking->status) === 'pending')>Pending</option>
                                <option value="confirmed" @selected(old('status', $booking->status) === 'confirmed')>Confirmed</option>
                                <option value="completed" @selected(old('status', $booking->status) === 'completed')>Completed</option>
                                <option value="cancelled" @selected(old('status', $booking->status) === 'cancelled')>Cancelled</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Jadwal & Biaya Sewa --}}
                <div class="border-t border-gray-100 pt-6">
                    <h2 class="mb-4 text-base font-bold text-gray-900">
                        Jadwal & Biaya Sewa
                    </h2>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="start_date" class="mb-2 block text-sm font-medium text-gray-700">
                                Tanggal Mulai
                            </label>
                            <input
                                type="date"
                                id="start_date"
                                name="start_date"
                                value="{{ old('start_date', $booking->start_date?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <div>
                            <label for="end_date" class="mb-2 block text-sm font-medium text-gray-700">
                                Tanggal Selesai
                            </label>
                            <input
                                type="date"
                                id="end_date"
                                name="end_date"
                                value="{{ old('end_date', $booking->end_date?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-3">
                        <div>
                            <label for="duration" class="mb-2 block text-sm font-medium text-gray-700">
                                Durasi (Hari)
                            </label>
                            <input
                                type="number"
                                id="duration"
                                name="duration"
                                min="1"
                                value="{{ old('duration', $booking->duration) }}"
                                placeholder="Otomatis dari tanggal"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <div>
                            <label for="price_per_day" class="mb-2 block text-sm font-medium text-gray-700">
                                Harga per Hari (Rp)
                            </label>
                            <input
                                type="number"
                                id="price_per_day"
                                name="price_per_day"
                                min="0"
                                value="{{ old('price_per_day', $booking->price_per_day ?? $booking->motor?->price_per_day) }}"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <div>
                            <label for="total_price" class="mb-2 block text-sm font-medium text-gray-700">
                                Total Harga (Rp)
                            </label>
                            <input
                                type="number"
                                id="total_price"
                                name="total_price"
                                min="0"
                                value="{{ old('total_price', $booking->total_price) }}"
                                placeholder="Otomatis dihitung"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="border-t border-gray-100 pt-6">
                    <label for="notes" class="mb-2 block text-sm font-medium text-gray-700">
                        Catatan
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="4"
                        placeholder="Contoh: Antar ke vila di Berawa jam 10 pagi, butuh 2 helm..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >{{ old('notes', $booking->notes) }}</textarea>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('admin.bookings.show', $booking) }}"
                        class="rounded-xl border border-gray-200 px-5 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="rounded-xl bg-orange-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-600"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const motorSelect = document.getElementById('motor_id');
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const durationInput = document.getElementById('duration');
        const pricePerDayInput = document.getElementById('price_per_day');
        const totalPriceInput = document.getElementById('total_price');

        function recalculateTotal() {
            const duration = parseInt(durationInput?.value || '0', 10);
            const pricePerDay = parseInt(pricePerDayInput?.value || '0', 10);

            if (duration > 0 && pricePerDay >= 0 && totalPriceInput) {
                totalPriceInput.value = String(duration * pricePerDay);
            }
        }

        function recalculateDurationFromDates() {
            if (!startDateInput?.value || !endDateInput?.value) return;

            const start = new Date(startDateInput.value);
            const end = new Date(endDateInput.value);
            const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));

            if (diffDays >= 0 && durationInput) {
                durationInput.value = String(Math.max(1, diffDays));
                recalculateTotal();
            }
        }

        motorSelect?.addEventListener('change', () => {
            const selectedOption = motorSelect.options[motorSelect.selectedIndex];
            const motorPrice = selectedOption?.dataset?.price;
            if (motorPrice && pricePerDayInput) {
                pricePerDayInput.value = motorPrice;
                recalculateTotal();
            }
        });

        startDateInput?.addEventListener('change', recalculateDurationFromDates);
        endDateInput?.addEventListener('change', recalculateDurationFromDates);
        durationInput?.addEventListener('input', recalculateTotal);
        pricePerDayInput?.addEventListener('input', recalculateTotal);
    </script>

@endsection
