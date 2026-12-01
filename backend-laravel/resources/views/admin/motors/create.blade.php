@extends('admin.layouts.app')

@section('title', 'Tambah Motor')

@section('page-title', 'Tambah Motor')

@section('content')

    <div class="mb-6">

        <a
            href="{{ route('admin.motors.index') }}"
            class="text-sm font-medium text-gray-500 hover:text-blue-600"
        >
            ← Kembali ke Data Motor
        </a>

    </div>


    <div class="mx-auto max-w-4xl">

        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-8">

                <h1 class="text-2xl font-bold text-gray-900">
                    Tambah Motor
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Masukkan informasi motor yang akan disewakan.
                </p>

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
                action="{{ route('admin.motors.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6"
            >

                @csrf


                {{-- Brand & Name --}}
                <div class="grid gap-5 sm:grid-cols-2">

                    <div>

                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Brand
                        </label>

                        <input
                            type="text"
                            name="brand"
                            value="{{ old('brand') }}"
                            placeholder="Contoh: Honda"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required
                        >

                    </div>


                    <div>

                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Nama Motor
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Scoopy"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required
                        >

                    </div>

                </div>


                {{-- Specs --}}
                <div class="grid gap-5 sm:grid-cols-3">

                    <div>

                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            CC
                        </label>

                        <input
                            type="number"
                            name="cc"
                            value="{{ old('cc') }}"
                            placeholder="110"
                            min="50"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required
                        >

                    </div>


                    <div>

                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Transmisi
                        </label>

                        <select
                            name="transmission"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required
                        >

                            <option value="">
                                Pilih transmisi
                            </option>

                            <option value="Automatic">
                                Automatic
                            </option>

                            <option value="Manual">
                                Manual
                            </option>

                        </select>

                    </div>


                    <div>

                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Kapasitas
                        </label>

                        <input
                            type="number"
                            name="capacity"
                            value="{{ old('capacity', 2) }}"
                            min="1"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required
                        >

                    </div>

                </div>


                {{-- Price --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Harga per Hari
                    </label>

                    <div class="relative">

                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="price_per_day"
                            value="{{ old('price_per_day') }}"
                            placeholder="75000"
                            min="0"
                            class="w-full rounded-xl border border-gray-200 py-3 pl-11 pr-4 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            required
                        >

                    </div>

                </div>


                {{-- Image --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Foto Motor
                    </label>

                    <input
                        type="file"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full rounded-xl border border-gray-200 bg-white text-sm text-gray-500 file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-medium file:text-blue-700 hover:file:bg-blue-100"
                    >

                    <p class="mt-2 text-xs text-gray-400">
                        Format JPG, PNG, WEBP. Maksimal 2MB.
                    </p>

                </div>


                {{-- Description (Indonesia) --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Deskripsi (Indonesia)
                    </label>

                    <textarea
                        name="description"
                        rows="4"
                        placeholder="Deskripsi motor dalam Bahasa Indonesia..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >{{ old('description') }}</textarea>

                </div>

                {{-- Description (English) --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Description (English)
                    </label>

                    <textarea
                        name="description_en"
                        rows="4"
                        placeholder="Motorbike description in English..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >{{ old('description_en') }}</textarea>

                </div>


                {{-- Status --}}
                <div>

                    <label class="flex cursor-pointer items-center gap-3">

                        <input
                            type="checkbox"
                            name="status"
                            value="1"
                            checked
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        >

                        <span>
                            <span class="block text-sm font-medium text-gray-700">
                                Motor aktif
                            </span>

                            <span class="block text-xs text-gray-400">
                                Motor dapat ditampilkan dan dibooking customer.
                            </span>
                        </span>

                    </label>

                </div>


                {{-- Actions --}}
                <div class="flex flex-col gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('admin.motors.index') }}"
                        class="rounded-xl border border-gray-200 px-5 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="rounded-xl bg-orange-500 px-5 py-3 text-sm font-semibold text-white hover:bg-orange-600"
                    >
                        Simpan Motor
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection