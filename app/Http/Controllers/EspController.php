<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class EspController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->all();

        Log::info('ESP32 Data Received', $data);

        return response()->json([
            'success' => true,
            'message' => 'Data received successfully',
            'data' => $data,
            'received_at' => now()->toDateTimeString()
        ]);
    }
}

