<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Exception;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    /**
     * Get admission fee settings for the website (no authentication required).
     */
    public function admissionFee(): JsonResponse
    {
        try {
            return response()->json([
                'status' => true,
                'data'   => Setting::getFee(),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
