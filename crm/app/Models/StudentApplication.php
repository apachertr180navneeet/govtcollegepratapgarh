<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentApplication extends Model
{
    use HasFactory;

    protected $table = "student_application";

    protected $fillable = [
        'application_request_id',
        'application_no',
        'candidate_name',
        'mobile',
        'father_name',
        'mother_name',
        'dob',
        'aadhar_card',
        'marksheet',
        'marksheetone',
        'marksheettwo',
        'marksheetthree',
        'marksheetfour',
        'status',
        'document_type',
        'status_cartifacate',
        'cc_cretifacate',
        'tc_cartificate',
        'tc_serial_no',
        'enrollment_no',
        'start_year',
        'end_year',
        'razorpay_order_id',
        'razorpay_payment_id',
        'payment_status',
        'paid_amount',
    ];
}
