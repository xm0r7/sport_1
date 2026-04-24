<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MedicalConsent;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalConsentController extends Controller
{
    public function show(Member $member)
    {
        $consent = MedicalConsent::where('member_id', $member->id)
            ->with('recorder')
            ->latest()
            ->first();

        return view('admin.medical_consents.show', compact('member', 'consent'));
    }

    public function create(Member $member)
    {
        $existing = MedicalConsent::where('member_id', $member->id)->latest()->first();
        return view('admin.medical_consents.create', compact('member', 'existing'));
    }

    public function store(Request $request, Member $member)
    {
        $request->validate([
            'has_medical_conditions' => 'required|boolean',
            'medical_conditions_details' => 'nullable|string|max:1000',
            'has_allergies' => 'required|boolean',
            'allergies_details' => 'nullable|string|max:1000',
            'has_injuries' => 'required|boolean',
            'injuries_details' => 'nullable|string|max:1000',
            'taking_medications' => 'required|boolean',
            'medications_details' => 'nullable|string|max:1000',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'consent_given' => 'required|boolean',
            'consent_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        MedicalConsent::create([
            'member_id' => $member->id,
            'recorded_by' => Auth::id(),
            'has_medical_conditions' => $request->boolean('has_medical_conditions'),
            'medical_conditions_details' => $request->medical_conditions_details,
            'has_allergies' => $request->boolean('has_allergies'),
            'allergies_details' => $request->allergies_details,
            'has_injuries' => $request->boolean('has_injuries'),
            'injuries_details' => $request->injuries_details,
            'taking_medications' => $request->boolean('taking_medications'),
            'medications_details' => $request->medications_details,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_phone' => $request->emergency_contact_phone,
            'consent_given' => $request->boolean('consent_given'),
            'consent_date' => $request->consent_date,
            'notes' => $request->notes,
        ]);

        logActivity('تسجيل موافقة طبية للعضو ' . $member->full_name);

        return redirect()->route('admin.members.medical-consent.show', $member)
            ->with('success', __('messages.medical_consent.saved'));
    }
}
