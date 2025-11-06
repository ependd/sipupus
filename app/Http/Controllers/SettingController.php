<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        
        // Pengaturan utama
        $loanDuration = $settings->get('loan_duration', (object)['value' => 7])->value;
        $finePerDay = $settings->get('fine_per_day', (object)['value' => 3000])->value;

        return view('settings.index', compact('loanDuration', 'finePerDay'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_duration' => 'required|integer|min:1',
            'fine_per_day' => 'required|integer|min:0',
        ]);

        Setting::updateOrCreate(
            ['key' => 'loan_duration'],
            ['value' => $validated['loan_duration']]
        );

        Setting::updateOrCreate(
            ['key' => 'fine_per_day'],
            ['value' => $validated['fine_per_day']]
        );

        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
