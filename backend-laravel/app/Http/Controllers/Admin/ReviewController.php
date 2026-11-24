<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Menampilkan semua review.
     */
    public function index(): View
    {
        $reviews = Review::latest()->paginate(10);

        return view('admin.reviews.index', [
            'reviews' => $reviews,
        ]);
    }

    /**
     * Menampilkan form tambah review.
     */
    public function create(): View
    {
        return view('admin.reviews.create');
    }

    /**
     * Menyimpan review baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'rating' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],

            'comment' => [
                'required',
                'string',
                'max:1000',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],
        ]);

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request
                ->file('profile_image')
                ->store('reviews', 'public');
        }

        $validated['status'] = $request->boolean('status');

        Review::create($validated);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit review.
     */
    public function edit(Review $review): View
    {
        return view('admin.reviews.edit', [
            'review' => $review,
        ]);
    }

    /**
     * Memperbarui review.
     */
    public function update(
        Request $request,
        Review $review
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'rating' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],

            'comment' => [
                'required',
                'string',
                'max:1000',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
         * Jika admin mengupload foto baru,
         * hapus foto lama terlebih dahulu.
         */
        if ($request->hasFile('profile_image')) {

            if ($review->profile_image) {
                Storage::disk('public')->delete(
                    $review->profile_image
                );
            }

            $validated['profile_image'] = $request
                ->file('profile_image')
                ->store('reviews', 'public');
        }

        /*
         * Jika tidak upload foto baru,
         * gunakan foto lama.
         */
        else {
            unset($validated['profile_image']);
        }

        $validated['status'] = $request->boolean('status');

        $review->update($validated);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review berhasil diperbarui.');
    }

    /**
     * Menghapus review.
     */
    public function destroy(Review $review): RedirectResponse
    {
        if ($review->profile_image) {
            Storage::disk('public')->delete(
                $review->profile_image
            );
        }

        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review berhasil dihapus.');
    }

    /**
     * Mengubah status review.
     */
    public function toggleStatus(Review $review): RedirectResponse
    {
        $review->update([
            'status' => !$review->status,
        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Status review berhasil diperbarui.');
    }
}