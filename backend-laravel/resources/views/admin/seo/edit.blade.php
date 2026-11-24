@extends('admin.layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            SEO Settings
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Kelola metadata SEO untuk halaman website.
        </p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Error --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Page Navigation --}}
    <div class="flex gap-2 border-b border-gray-200">
        <a
            href="{{ route('admin.seo.edit', 'home') }}"
            class="border-b-2 px-4 py-3 text-sm font-medium transition
                {{ $seo->page === 'home'
                    ? 'border-orange-500 text-orange-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700' }}"
        >
            Home
        </a>

        <a
            href="{{ route('admin.seo.edit', 'motor') }}"
            class="border-b-2 px-4 py-3 text-sm font-medium transition
                {{ $seo->page === 'motor'
                    ? 'border-orange-500 text-orange-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700' }}"
        >
            Motor
        </a>
    </div>

    {{-- SEO Form --}}
    <form
        action="{{ route('admin.seo.update', $seo->page) }}"
        method="POST"
        class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
    >
        @csrf
        @method('PUT')

        {{-- Search Engine Section --}}
        <div class="border-b border-gray-200 p-6">

            <div class="mb-5">
                <h2 class="text-base font-semibold text-gray-900">
                    Search Engine
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Metadata yang digunakan mesin pencari untuk memahami halaman.
                </p>
            </div>

            <div class="space-y-5">

                {{-- Page --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Halaman
                    </label>

                    <input
                        type="text"
                        value="{{ ucfirst($seo->page) }}"
                        disabled
                        class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 text-sm text-gray-600"
                    >
                </div>

                {{-- SEO Title --}}
                <div>
                    <label
                        for="title"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        SEO Title
                    </label>

                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title', $seo->title) }}"
                        maxlength="255"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                        placeholder="Masukkan SEO title"
                    >

                    <p class="mt-1.5 text-xs text-gray-500">
                        Judul utama yang digunakan pada hasil pencarian.
                    </p>
                </div>

                {{-- Meta Description --}}
                <div>
                    <label
                        for="description"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Meta Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                        placeholder="Masukkan meta description"
                    >{{ old('description', $seo->description) }}</textarea>

                    <p class="mt-1.5 text-xs text-gray-500">
                        Deskripsi singkat mengenai isi halaman.
                    </p>
                </div>

            </div>
        </div>

        {{-- Social Media Section --}}
        <div class="border-b border-gray-200 p-6">

            <div class="mb-5">
                <h2 class="text-base font-semibold text-gray-900">
                    Social Media
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi yang digunakan ketika halaman dibagikan ke media sosial.
                </p>
            </div>

            <div class="space-y-5">

                {{-- OG Title --}}
                <div>
                    <label
                        for="og_title"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Open Graph Title
                    </label>

                    <input
                        id="og_title"
                        type="text"
                        name="og_title"
                        value="{{ old('og_title', $seo->og_title) }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                        placeholder="Masukkan Open Graph title"
                    >
                </div>

                {{-- OG Description --}}
                <div>
                    <label
                        for="og_description"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Open Graph Description
                    </label>

                    <textarea
                        id="og_description"
                        name="og_description"
                        rows="4"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                        placeholder="Masukkan Open Graph description"
                    >{{ old('og_description', $seo->og_description) }}</textarea>
                </div>

                {{-- OG Image --}}
                <div>
                    <label
                        for="og_image"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Open Graph Image
                    </label>

                    <input
                        id="og_image"
                        type="text"
                        name="og_image"
                        value="{{ old('og_image', $seo->og_image) }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                        placeholder="/images/og-home.jpg"
                    >

                    <p class="mt-1.5 text-xs text-gray-500">
                        Path gambar yang digunakan saat halaman dibagikan.
                    </p>
                </div>

            </div>
        </div>

        {{-- Form Footer --}}
        <div class="flex items-center justify-end gap-3 bg-gray-50 px-6 py-4">

            <a
                href="{{ route('admin.dashboard') }}"
                class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
            >
                Batal
            </a>

            <button
                type="submit"
                class="rounded-lg bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection