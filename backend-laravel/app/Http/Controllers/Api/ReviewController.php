<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function index(): JsonResponse
    {
        $reviews = Review::where('status', true)
            ->latest()
            ->get()
            ->map(function ($review) {
                return [
                    'id' => $review->id,
                    'name' => $review->name,
                    'profile_image' => $review->profile_image
                        ? asset('storage/' . $review->profile_image)
                        : null,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data review berhasil diambil.',
            'data' => $reviews,
        ]);
    }
}