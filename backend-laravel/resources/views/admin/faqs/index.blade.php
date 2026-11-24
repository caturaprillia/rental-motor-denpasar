@extends('admin.layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                FAQ
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola pertanyaan dan jawaban yang ditampilkan di website.
            </p>
        </div>

        <a
            href="{{ route('admin.faqs.create') }}"
            class="inline-flex items-center justify-center rounded-xl
                   bg-orange-500 px-5 py-3 text-sm font-semibold
                   text-white transition hover:bg-orange-600"
        >
            + Tambah FAQ
        </a>

    </div>

    {{-- Success --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200
                    bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200
                bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="border-b border-gray-200 bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-600">
                            Pertanyaan
                        </th>

                        <th class="px-6 py-4 text-left font-semibold text-gray-600">
                            Jawaban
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

                    @forelse($faqs as $faq)

                        <tr class="hover:bg-gray-50">

                            <td class="max-w-sm px-6 py-4">
                                <p class="font-semibold text-gray-900">
                                    {{ $faq->question }}
                                </p>
                            </td>

                            <td class="max-w-lg px-6 py-4">
                                <p class="line-clamp-2 text-gray-600">
                                    {{ $faq->answer }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">

                                @if($faq->status)

                                    <span
                                        class="inline-flex rounded-full
                                               bg-green-100 px-3 py-1
                                               text-xs font-semibold
                                               text-green-700"
                                    >
                                        Aktif
                                    </span>

                                @else

                                    <span
                                        class="inline-flex rounded-full
                                               bg-gray-100 px-3 py-1
                                               text-xs font-semibold
                                               text-gray-600"
                                    >
                                        Nonaktif
                                    </span>

                                @endif

                            </td>

                            <td class="whitespace-nowrap px-6 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    {{-- Toggle --}}
                                    <form
                                        action="{{ route('admin.faqs.toggle-status', $faq) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded-lg px-3 py-2
                                                   text-xs font-semibold
                                                   text-blue-600
                                                   hover:bg-blue-50"
                                        >
                                            {{ $faq->status
                                                ? 'Nonaktifkan'
                                                : 'Aktifkan'
                                            }}
                                        </button>
                                    </form>

                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('admin.faqs.edit', $faq) }}"
                                        class="rounded-lg px-3 py-2
                                               text-xs font-semibold
                                               text-gray-600
                                               hover:bg-gray-100"
                                    >
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form
                                        action="{{ route('admin.faqs.destroy', $faq) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg px-3 py-2
                                                   text-xs font-semibold
                                                   text-red-600
                                                   hover:bg-red-50"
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
                                colspan="4"
                                class="px-6 py-12 text-center text-gray-500"
                            >
                                Belum ada FAQ.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($faqs->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $faqs->links() }}
            </div>
        @endif

    </div>

</div>

@endsection