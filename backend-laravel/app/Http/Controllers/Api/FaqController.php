<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;

class FaqController extends Controller
{
    public function index(): JsonResponse
    {
        $faqs = Faq::where('status', true)
            ->latest()
            ->get()
            ->map(function ($faq) {
                return [
                    'id' => $faq->id,
                    'question' => $faq->question,
                    'question_en' => $faq->question_en,
                    'answer' => $faq->answer,
                    'answer_en' => $faq->answer_en,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data FAQ berhasil diambil.',
            'data' => $faqs,
        ]);
    }
}