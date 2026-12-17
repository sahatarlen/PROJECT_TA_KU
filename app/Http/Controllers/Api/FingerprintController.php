<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aktivitas;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Exception;

class FingerprintController extends Controller
{
    public function store(Request $request)
    {
        try {
            Log::info('ESP32 Fingerprint Request Received', [
                'method' => $request->method(),
                'url' => $request->url(),
                'all_data' => $request->all(),
                'headers' => $request->headers->all(),
            ]);

            $data = $request->validate([
                'finger_id' => 'required|integer',
                'status'    => 'required|string',
            ]);

            Log::info('Data validated successfully', $data);

            $record = Aktivitas::create($data);

            Log::info('Record created in database', $record->toArray());

            return response()->json([
                'success' => true,
                'message' => 'Log tersimpan',
                'data' => $record
            ], 201);

        } catch (ValidationException $e) {
            Log::error('Validation error', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);

        } catch (Exception $e) {
            Log::error('Error saving fingerprint', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request_data' => $request->all(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan log: ' . $e->getMessage()
            ], 500);
        }
    }
}
