<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'settings';

    protected $fillable = [
        'admission_fee',
        'processing_charge',
    ];

    /**
     * Return fee breakdown and total in INR and paise.
     */
    public static function getFee(): array
    {
        $setting = static::first();

        $admissionFee = $setting ? (float) $setting->admission_fee : 1.00;
        $processingCharge = $setting ? (float) $setting->processing_charge : 0.00;
        $totalFee = round($admissionFee + $processingCharge, 2);

        return [
            'admission_fee'     => round($admissionFee, 2),
            'processing_charge' => round($processingCharge, 2),
            'total_fee'         => $totalFee,
            'total_fee_paise'   => (int) round($totalFee * 100),
        ];
    }
}
