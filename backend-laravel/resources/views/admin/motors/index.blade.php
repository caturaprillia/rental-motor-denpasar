@extends('admin.layouts.app')

@section('title', 'Data Motor')

@section('page-title', 'Data Motor')

@section('content')

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Data Motor
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola motor yang tersedia untuk rental.
            </p>
        </div>

        <a
            href="{{ route('admin.motors.create') }}"
            class="inline-flex items-center justify-center rounded-xl bg-orange-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-600"
        >
            + Tambah Motor
        </a>

    </div>


    {{-- Success --}}
    @if (session('success'))

        <div class="mb-6 rounded-xl border border-green-100 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Error --}}
    @if (session('error'))

        <div class="mb-6 rounded-xl border border-red-100 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>

    @endif


    {{-- Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px]">

                <thead class="bg-gray-50">

                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">

                        <th class="px-6 py-4">
                            Motor
                        </th>

                        <th class="px-6 py-4">
                            Spesifikasi
                        </th>

                        <th class="px-6 py-4">
                            Harga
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

                    @forelse ($motors as $motor)

                        <tr class="text-sm hover:bg-gray-50">

                            {{-- Motor --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center gap-4">

                                    @if ($motor->image)

                                        <img
                                            src="{{ asset('storage/' . $motor->image) }}"
                                            alt="{{ $motor->name }}"
                                            class="h-14 w-20 rounded-xl object-cover"
                                        >

                                    @else

                                        <div class="flex h-14 w-20 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                            🏍️
                                        </div>

                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-900">
                                            {{ $motor->brand }}
                                            {{ $motor->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $motor->slug }}
                                        </p>
                                    </div>

                                </div>

                            </td>


                            {{-- Spesifikasi --}}
                            <td class="px-6 py-4 text-gray-600">

                                <p>
                                    {{ $motor->cc }}cc
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $motor->transmission }}
                                    ·
                                    {{ $motor->capacity }} orang
                                </p>

                            </td>


                            {{-- Harga --}}
                            <td class="px-6 py-4">

                                <p class="font-semibold text-gray-900">
                                    Rp{{ number_format($motor->price_per_day, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    per hari
                                </p>

                            </td>


                            {{-- Status --}}
                            <td class="px-6 py-4">

                                @if ($motor->status)

                                    <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                                        Aktif
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-500">
                                        Nonaktif
                                    </span>

                                @endif

                            </td>


                            {{-- Action --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center gap-2">

                                    <a
                                        href="{{ route('admin.motors.edit', $motor) }}"
                                        class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100"
                                    >
                                        Edit
                                    </a>


                                    <form
                                        action="{{ route('admin.motors.toggle-status', $motor) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-200"
                                        >
                                            {{ $motor->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>

                                    </form>


                                    <form
                                        action="{{ route('admin.motors.destroy', $motor) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus motor ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-100"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="px-6 py-12 text-center"
                            >

                                <p class="text-sm font-medium text-gray-700">
                                    Belum ada data motor.
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    Tambahkan motor pertama melalui tombol di atas.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        @if ($motors->hasPages())

            <div class="border-t border-gray-100 px-6 py-4">
                {{ $motors->links() }}
            </div>

        @endif

    </div>

@endsection