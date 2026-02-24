<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class AdminSettingsController extends Controller
{
    public function editCommission()
    {
        $min = Setting::getValue('commission_minimum');
        if ($min) {
            $min = json_decode($min, true);
            // Migration from old single-type format to new dual-type format
            if (isset($min['type'])) {
                $min = [
                    'percentage' => $min['type'] === 'percentage' ? $min['value'] : 0,
                    'flat' => $min['type'] === 'flat' ? $min['value'] : 0,
                    'currency' => $min['currency'] ?? 'NPR',
                ];
            }
        } else {
            $min = config('commission.minimum');
        }
        return view('admin.settings.commission', compact('min'));
    }

    public function updateCommission(Request $request)
    {
        $validated = $request->validate([
            'percentage' => 'required|numeric|min:0|max:100',
            'flat' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
        ]);
        $data = [
            'percentage' => (float) $validated['percentage'],
            'flat' => (float) $validated['flat'],
            'currency' => $validated['currency'] ?: 'NPR',
        ];
        Setting::setValue('commission_minimum', json_encode($data));
        return redirect()->back()->with('success', 'Minimum commission settings updated.');
    }
}
