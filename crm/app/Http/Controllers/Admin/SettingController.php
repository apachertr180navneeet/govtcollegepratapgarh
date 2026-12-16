<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        if (!$setting) {
            $setting = Setting::create([
                'admission_fee'     => 1.00,
                'processing_charge' => 0.00,
            ]);
        }

        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'admission_fee'     => 'required|numeric|min:1',
            'processing_charge' => 'nullable|numeric|min:0',
        ]);

        $setting = Setting::first() ?? new Setting();
        $setting->admission_fee = round((float) $validated['admission_fee'], 2);
        $setting->processing_charge = round((float) ($validated['processing_charge'] ?? 0), 2);
        $setting->save();

        return redirect()->back()->with('success', 'Admission fee settings updated successfully.');
    }
}
