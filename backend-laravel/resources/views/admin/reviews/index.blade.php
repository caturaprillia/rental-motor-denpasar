@extends('admin.layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Review
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola review pelanggan yang ditampilkan di website.
            </p>
        </div>

        <a
            href="{{ route('admin.reviews.create') }}"
            class="inline-flex items-center justify-center rounded-xl bg-orange-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-600"
        >
            + Tambah Review
        </a>

    </div>


    {{-- Success Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- Error Message --}}
    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif


    {{-- Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="border-b border-gray-200 bg-gray-50">
                    <tr>

                        <th class="px-6 py-4 text-left font-semibold text-gray-600">
                            Review
                        </th>

                        <th class="px-6 py-4 text-left font-semibold text-gray-600">
                            Rating
                        </th>

                        <th class="px-6 py-4 text-left font-semibold text-gray-600">
                            Komentar
                        </th>

                        <th class="px-6 py-4 text-left font-semibold text-gray-600">
                            Status
                        </th>

                        <th class="px-6 py-4 text-right font-semibold text-gray-600">
                            Action
                        </th>

                    </tr>
                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($reviews as $review)

                        <tr class="hover:bg-gray-50">

                            {{-- Profile --}}
                            <td class="whitespace-nowrap px-6 py-4">

                                <div class="flex items-center gap-3">

                                    @if($review->profile_image)

                                        <img
                                            src="{{ asset('storage/' . $review->profile_image) }}"
                                            alt="{{ $review->name }}"
                                            class="h-11 w-11 rounded-full object-cover"
                                        >

                                    @else

                                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-600">
                                            {{ strtoupper(substr($review->name, 0, 1)) }}
                                        </div>

                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-900">
                                            {{ $review->name }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $review->created_at->format('d M Y') }}
                                        </p>
                                    </div>

                                </div>

                            </td>


                            {{-- Rating --}}
                            <td class="whitespace-nowrap px-6 py-4">

                                <div class="text-sm text-yellow-500">
                                    @for($i = 1; $i <= 5; $i++)

                                        @if($i <= $review->rating)
                                            ★
                                        @else
                                            <span class="text-gray-300">★</span>
                                        @endif

                                    @endfor
                                </div>

                            </td>


                            {{-- Comment --}}
                            <td class="max-w-md px-6 py-4">

                                <p class="line-clamp-2 text-gray-600">
                                    {{ $review->comment }}
                                </p>

                            </td>


                            {{-- Status --}}
                            <td class="whitespace-nowrap px-6 py-4">

                                @if($review->status)

                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Aktif
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        Nonaktif
                                    </span>

                                @endif

                            </td>


                            {{-- Actions --}}
                            <td class="whitespace-nowrap px-6 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    {{-- Toggle --}}
                                    <form
                                        action="{{ route('admin.reviews.toggle-status', $review) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-50"
                                        >
                                            {{ $review->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>


                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('admin.reviews.edit', $review) }}"
                                        class="rounded-lg px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100"
                                    >
                                        Edit
                                    </a>


                                    {{-- Delete --}}
                                    <form
                                        action="{{ route('admin.reviews.destroy', $review) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus review ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50"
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
                                class="px-6 py-12 text-center text-gray-500"
                            >
                                Belum ada review.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if($reviews->hasPages())

            <div class="border-t border-gray-200 px-6 py-4">
                {{ $reviews->links() }}
            </div>

        @endif

    </div>

</div>

@endsection