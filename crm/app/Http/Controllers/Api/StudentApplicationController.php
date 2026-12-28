<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\StudentApplication;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StudentApplicationController extends Controller
{
    /**
     * Store a new student application with document/image uploads (no authentication required).
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'application_no' => 'required|string|max:255',
            'candidate_name' => 'required|string|max:255',
            'mobile'         => 'required|string|max:20',
            'father_name'    => 'required|string|max:255',
            'mother_name'    => 'required|string|max:255',
            'dob'            => 'required|string|max:255',
            'document_type'  => 'nullable|string|max:255',
            'enrollment_no'  => 'nullable|string|max:255',
            'start_year'     => 'nullable|digits:4|integer|min:1950|max:2100',
            'end_year'       => 'nullable|digits:4|integer|min:1950|max:2100',
            'aadhar_card'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'marksheet'      => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'marksheetone'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'marksheettwo'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'marksheetthree' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'marksheetfour'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $validator->after(function ($v) use ($request) {
            if ($request->filled('start_year') && $request->filled('end_year')) {
                if ((int) $request->input('end_year') < (int) $request->input('start_year')) {
                    $v->errors()->add('end_year', 'End year must be greater than or equal to start year.');
                }
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            if (!Storage::disk('public')->exists('student_docs')) {
                Storage::disk('public')->makeDirectory('student_docs');
            }

            $applicationRequestId = strtoupper('APP-' . uniqid() . '-' . rand(1000, 9999));

            $orderId = $request->input('razorpay_order_id');
            $paymentId = $request->input('razorpay_payment_id');
            $signature = $request->input('razorpay_signature');
            $paymentStatus = 'pending';
            $paidAmount = null;

            if ($orderId && $paymentId && $signature) {
                $secret = config('services.razorpay.secret');
                if ($secret) {
                    $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);
                    if (hash_equals($expected, $signature)) {
                        $paymentStatus = 'captured';
                        $paidAmount = Setting::getFee()['total_fee'];
                    }
                }
            }

            $application = StudentApplication::create([
                'application_request_id' => $applicationRequestId,
                'application_no'         => $request->input('application_no'),
                'candidate_name'         => $request->input('candidate_name'),
                'mobile'                 => $request->input('mobile'),
                'father_name'            => $request->input('father_name'),
                'mother_name'            => $request->input('mother_name'),
                'dob'                    => $request->input('dob'),
                'document_type'          => $request->input('document_type', 'cc_only'),
                'enrollment_no'          => $request->filled('enrollment_no') ? trim((string) $request->input('enrollment_no')) : null,
                'start_year'             => $request->filled('start_year') ? trim((string) $request->input('start_year')) : null,
                'end_year'               => $request->filled('end_year') ? trim((string) $request->input('end_year')) : null,
                'status'                 => 'pending',
                'status_cartifacate'     => '0',
                'razorpay_order_id'      => $orderId,
                'razorpay_payment_id'    => $paymentId,
                'payment_status'         => $paymentStatus,
                'paid_amount'            => $paidAmount,
                'aadhar_card'            => $this->storeDocument($request, 'aadhar_card'),
                'marksheet'              => $this->storeDocument($request, 'marksheet'),
                'marksheetone'           => $this->storeDocument($request, 'marksheetone'),
                'marksheettwo'           => $this->storeDocument($request, 'marksheettwo'),
                'marksheetthree'         => $this->storeDocument($request, 'marksheetthree'),
                'marksheetfour'          => $this->storeDocument($request, 'marksheetfour'),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Student application submitted successfully.',
                'data'    => $application,
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store an uploaded document on the public disk and return its asset URL.
     */
    private function storeDocument(Request $request, string $field): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $path = $request->file($field)->store('student_docs', 'public');

        return asset('public/storage/' . $path);
    }
}
