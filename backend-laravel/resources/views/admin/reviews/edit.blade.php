@extends('admin.layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <a
            href="{{ route('admin.reviews.index') }}"
            class="text-sm font-medium text-blue-600 hover:text-blue-700"
        >
            ← Kembali ke Review
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-900">
            Edit Review
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui informasi review pelanggan.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

        <form
            action="{{ route('admin.reviews.update', $review) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label
                    for="name"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Nama Pelanggan
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $review->name) }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                           outline-none transition
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                @error('name')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Foto Profile --}}
            <div>
                <label
                    for="profile_image"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Foto Profile
                </label>

                {{-- Foto lama --}}
                @if($review->profile_image)
                    <div class="mb-4 flex items-center gap-4">
                        <img
                            src="{{ asset('storage/' . $review->profile_image) }}"
                            alt="{{ $review->name }}"
                            class="h-16 w-16 rounded-full object-cover"
                        >

                        <div>
                            <p class="text-sm font-medium text-gray-700">
                                Foto saat ini
                            </p>

                            <p class="text-xs text-gray-500">
                                Upload foto baru jika ingin menggantinya.
                            </p>
                        </div>
                    </div>
                @endif

                <input
                    type="file"
                    id="profile_image"
                    name="profile_image"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="block w-full rounded-xl border border-gray-300
                           bg-white text-sm text-gray-600
                           file:mr-4 file:rounded-lg file:border-0
                           file:bg-blue-50 file:px-4 file:py-2
                           file:text-sm file:font-semibold
                           file:text-blue-600
                           hover:file:bg-blue-100"
                >

                <p class="mt-1 text-xs text-gray-500">
                    Kosongkan jika tidak ingin mengganti foto.
                    Maksimal 2 MB.
                </p>

                @error('profile_image')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Rating --}}
            <div>
                <label
                    for="rating"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Rating
                </label>

                <select
                    id="rating"
                    name="rating"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                           outline-none transition
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                    @for($i = 5; $i >= 1; $i--)
                        <option
                            value="{{ $i }}"
                            {{ old('rating', $review->rating) == $i ? 'selected' : '' }}
                        >
                            {{ $i }} ★
                        </option>
                    @endfor
                </select>

                @error('rating')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Komentar --}}
            <div>
                <label
                    for="comment"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Komentar
                </label>

                <textarea
                    id="comment"
                    name="comment"
                    rows="5"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                           outline-none transition
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >{{ old('comment', $review->comment) }}</textarea>

                @error('comment')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label class="flex cursor-pointer items-center gap-3">
                    <input
                        type="checkbox"
                        name="status"
                        value="1"
                        {{ old('status', $review->status) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-300 text-blue-600
                               focus:ring-blue-500"
                    >

                    <span class="text-sm font-medium text-gray-700">
                        Tampilkan review di website
                    </span>
                </label>
            </div>

            {{-- Action --}}
            <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6">

                <a
                    href="{{ route('admin.reviews.index') }}"
                    class="rounded-xl border border-gray-300 px-5 py-3
                           text-sm font-semibold text-gray-600
                           transition hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-orange-500 px-5 py-3
                           text-sm font-semibold text-white
                           transition hover:bg-orange-600"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection