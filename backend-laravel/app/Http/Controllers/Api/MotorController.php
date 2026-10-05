<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\JsonResponse;

class MotorController extends Controller
{
    public function index(): JsonResponse
    {
        $motors = Motor::where('status', true)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil diambil.',
            'data' => $motors,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $motor = Motor::where('slug', $slug)
            ->where('status', true)
            ->first();

        if (!$motor) {
            return response()->json([
                'success' => false,
                'message' => 'Motor tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail motor berhasil diambil.',
            'data' => $motor,
        ]);
    }
}