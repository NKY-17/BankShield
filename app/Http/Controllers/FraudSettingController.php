<?php

namespace App\Http\Controllers;

use App\Models\FraudSetting;
use Illuminate\Http\Request;

class FraudSettingController extends Controller
{
    // Display fraud settings
    public function index()
    {
        $settings = FraudSetting::firstOrCreate([], [
            'max_transaction_limit' => 50000,
            'max_frequency_count' => 2,
            'frequency_time_window' => 10,
        ]);

        return view('fraud.settings', compact('settings'));
    }

    // Update fraud settings
    public function update(Request $request)
    {
        $validated = $request->validate([
            'max_transaction_limit' => 'required|numeric|min:1',
            'max_frequency_count' => 'required|integer|min:1|max:100',
            'frequency_time_window' => 'required|integer|min:1|max:1440',
        ]);

        $settings = FraudSetting::firstOrCreate([], [
            'max_transaction_limit' => 50000,
            'max_frequency_count' => 2,
            'frequency_time_window' => 10,
        ]);

        $settings->update([
            'max_transaction_limit' => $validated['max_transaction_limit'],
            'max_frequency_count' => $validated['max_frequency_count'],
            'frequency_time_window' => $validated['frequency_time_window'],
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('fraud.settings')
            ->with('success', 'Fraud settings updated successfully.');
    }
}