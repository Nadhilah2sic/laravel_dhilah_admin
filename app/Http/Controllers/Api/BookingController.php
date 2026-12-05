<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Menerima booking dari aplikasi Pengguna (POST /api/bookings).
     *
     * Bila ADMIN_API_TOKEN diisi di .env, request wajib membawa
     * header "Authorization: Bearer <token>" yang sama.
     */
    public function store(Request $request): JsonResponse
    {
        $token = config('services.admin_api.token');

        if (filled($token) && ! hash_equals((string) $token, (string) $request->bearerToken())) {
            return response()->json([
                'success' => false,
                'message' => 'Token API tidak valid.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'code' => ['required', 'string', 'max:20'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'pet_id' => ['required', 'integer', 'exists:pets,id'],
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'booking_date' => ['required', 'date'],
            'booking_time' => ['required'],
            'complaint' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'status' => ['nullable', 'in:pending,approved,rejected,cancelled,completed'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data booking tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Booking dengan kode yang sama sudah ada (mis. database dipakai bersama).
        $existing = Booking::where('code', $request->code)->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'message' => 'Booking sudah ada di sistem Admin.',
                'data' => $existing,
            ], 200);
        }

        try {
            $booking = Booking::create([
                'code' => $request->code,
                'user_id' => $request->user_id,
                'pet_id' => $request->pet_id,
                'doctor_id' => $request->doctor_id,
                'booking_date' => $request->booking_date,
                'booking_time' => $request->booking_time,
                'complaint' => $request->complaint ?? '-',
                'notes' => $request->notes,
                'status' => $request->status ?? 'pending',
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan booking dari API: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Booking gagal disimpan di sistem Admin.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil diterima oleh Admin.',
            'data' => $booking,
        ], 201);
    }
}
