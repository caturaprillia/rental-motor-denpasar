@extends('admin.layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <a
            href="{{ route('admin.faqs.index') }}"
            class="text-sm font-medium text-blue-600 hover:text-blue-700"
        >
            ← Kembali ke FAQ
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-900">
            Edit FAQ
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui pertanyaan dan jawaban FAQ.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

        <form
            action="{{ route('admin.faqs.update', $faq) }}"
            method="POST"
            class="space-y-6"
        >

            @csrf
            @method('PUT')

            {{-- Pertanyaan (Indonesia) --}}
            <div>
                <label
                    for="question"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Pertanyaan (Indonesia)
                </label>

                <input
                    type="text"
                    id="question"
                    name="question"
                    value="{{ old('question', $faq->question) }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3
                           text-sm outline-none transition
                           focus:border-blue-500 focus:ring-2
                           focus:ring-blue-100"
                >

                @error('question')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Jawaban (Indonesia) --}}
            <div>
                <label
                    for="answer"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Jawaban (Indonesia)
                </label>

                <textarea
                    id="answer"
                    name="answer"
                    rows="5"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3
                           text-sm outline-none transition
                           focus:border-blue-500 focus:ring-2
                           focus:ring-blue-100"
                >{{ old('answer', $faq->answer) }}</textarea>

                @error('answer')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Pertanyaan (English) --}}
            <div class="border-t border-gray-100 pt-6">
                <label
                    for="question_en"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Question (English)
                </label>

                <input
                    type="text"
                    id="question_en"
                    name="question_en"
                    value="{{ old('question_en', $faq->question_en) }}"
                    placeholder="Example: Can I book a motorbike online?"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3
                           text-sm outline-none transition
                           focus:border-blue-500 focus:ring-2
                           focus:ring-blue-100"
                >

                @error('question_en')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Jawaban (English) --}}
            <div>
                <label
                    for="answer_en"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Answer (English)
                </label>

                <textarea
                    id="answer_en"
                    name="answer_en"
                    rows="5"
                    placeholder="Write the English answer here..."
                    class="w-full rounded-xl border border-gray-300 px-4 py-3
                           text-sm outline-none transition
                           focus:border-blue-500 focus:ring-2
                           focus:ring-blue-100"
                >{{ old('answer_en', $faq->answer_en) }}</textarea>

                @error('answer_en')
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
                        {{ old('status', $faq->status) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-300
                               text-blue-600 focus:ring-blue-500"
                    >

                    <span class="text-sm font-medium text-gray-700">
                        Tampilkan FAQ di website
                    </span>

                </label>
            </div>

            {{-- Action --}}
            <div class="flex items-center justify-end gap-3
                        border-t border-gray-100 pt-6">

                <a
                    href="{{ route('admin.faqs.index') }}"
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