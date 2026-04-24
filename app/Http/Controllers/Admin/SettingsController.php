<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    /**
     * Display the settings form
     */
    public function index()
    {
        $settings = Setting::getMultiple([
            'club_name',
            'club_logo',
            'club_phone',
            'club_address',
            'currency',
            'currency_symbol',
            'subscription_grace_days',
            'report_header_text',
            'report_footer_text'
        ]);

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update the settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'club_name' => 'required|string|max:255',
            'club_phone' => 'required|string|max:20',
            'club_address' => 'required|string|max:500',
            'currency' => 'required|string|size:3',
            'currency_symbol' => 'required|string|max:5',
            'subscription_grace_days' => 'required|integer|min:0|max:365',
            'report_header_text' => 'required|string|max:255',
            'report_footer_text' => 'required|string|max:255',
            'club_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle logo upload
        if ($request->hasFile('club_logo')) {
            // Delete old logo if exists
            $oldLogo = Setting::get('club_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            // Store new logo
            $logoPath = $request->file('club_logo')->store('logos', 'public');
            Setting::set('club_logo', $logoPath, 'string');
        }

        // Update other settings
        $settingsToUpdate = [
            'club_name' => ['value' => $request->club_name, 'type' => 'string'],
            'club_phone' => ['value' => $request->club_phone, 'type' => 'string'],
            'club_address' => ['value' => $request->club_address, 'type' => 'string'],
            'currency' => ['value' => strtoupper($request->currency), 'type' => 'string'],
            'currency_symbol' => ['value' => $request->currency_symbol, 'type' => 'string'],
            'subscription_grace_days' => ['value' => $request->subscription_grace_days, 'type' => 'integer'],
            'report_header_text' => ['value' => $request->report_header_text, 'type' => 'string'],
            'report_footer_text' => ['value' => $request->report_footer_text, 'type' => 'string'],
        ];

        foreach ($settingsToUpdate as $key => $data) {
            Setting::set($key, $data['value'], $data['type']);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', __('messages.settings.updated'));
    }
}