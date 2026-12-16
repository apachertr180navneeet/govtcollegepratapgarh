<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\StudentApplication;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class RazorpayController extends Controller
{
    /**
     * Create a Razorpay Order with auto-capture enabled using fee from CRM settings.
     */
    public function createOrder(Request $request): JsonResponse
    {
        $key = config('services.razorpay.key');
        $secret = config('services.razorpay.secret');

        if (!$key || !$secret) {
            return response()->json([
                'status'  => false,
                'message' => 'Razorpay credentials are not configured on the server.',
            ], 500);
        }

        try {
            $fee = Setting::getFee();
            $receipt = 'GPGC-' . time() . '-' . rand(1000, 9999);

            $response = Http::withBasicAuth($key, $secret)
                ->timeout(20)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount'          => $fee['total_fee_paise'],
                    'currency'        => 'INR',
                    'receipt'         => $receipt,
                    'payment_capture' => 1,
                    'notes'           => [
                        'candidate_name' => (string) $request->input('candidate_name', ''),
                        'application_no' => (string) $request->input('application_no', ''),
                        'mobile'         => (string) $request->input('mobile', ''),
                        'session'        => '2026-27',
                    ],
                ]);

            if (!$response->successful()) {
                $errBody = $response->json();
                $errMsg = $errBody['error']['description'] ?? 'Failed to create Razorpay order.';

                return response()->json([
                    'status'  => false,
                    'message' => $errMsg,
                ], 502);
            }

            $order = $response->json();

            return response()->json([
                'status' => true,
                'data'   => [
                    'order_id'          => $order['id'],
                    'amount'            => $fee['total_fee'],
                    'amount_paise'      => $fee['total_fee_paise'],
                    'admission_fee'     => $fee['admission_fee'],
                    'processing_charge' => $fee['processing_charge'],
                    'currency'          => $order['currency'] ?? 'INR',
                    'key'               => $key,
                ],
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verify Razorpay payment signature (HMAC-SHA256) and optionally update an application record.
     */
    public function verifyPayment(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'razorpay_order_id'      => 'required|string',
            'razorpay_payment_id'    => 'required|string',
            'razorpay_signature'     => 'required|string',
            'application_request_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $secret = config('services.razorpay.secret');
        if (!$secret) {
            return response()->json([
                'status'  => false,
                'message' => 'Razorpay secret is not configured on the server.',
            ], 500);
        }

        $orderId = $request->input('razorpay_order_id');
        $paymentId = $request->input('razorpay_payment_id');
        $signature = $request->input('razorpay_signature');

        $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);
        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'status'   => false,
                'verified' => false,
                'message'  => 'Invalid payment signature.',
            ], 400);
        }

        try {
            $fee = Setting::getFee();

            if ($request->filled('application_request_id')) {
                StudentApplication::where('application_request_id', $request->input('application_request_id'))
                    ->update([
                        'razorpay_order_id'   => $orderId,
                        'razorpay_payment_id' => $paymentId,
                        'payment_status'      => 'captured',
                        'paid_amount'         => $fee['total_fee'],
                        'updated_at'          => now(),
                    ]);
            }

            return response()->json([
                'status'   => true,
                'verified' => true,
                'message'  => 'Payment verified successfully.',
                'data'     => [
                    'razorpay_order_id'   => $orderId,
                    'razorpay_payment_id' => $paymentId,
                    'payment_status'      => 'captured',
                    'paid_amount'         => $fee['total_fee'],
                ],
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
