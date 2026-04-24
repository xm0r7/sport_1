<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\BodyMeasurement;
use App\Models\Coach;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BodyMeasurementController extends Controller
{
    private function getCoach(): Coach
    {
        return Coach::where('user_id', Auth::id())->first();
    }

    private function verifyMemberBelongsToCoach(Coach $coach, Member $member): void
    {
        $isMine = \DB::table('program_member')
            ->join('training_programs', 'program_member.training_program_id', '=', 'training_programs.id')
            ->where('training_programs.coach_id', $coach->id)
            ->where('program_member.member_id', $member->id)
            ->exists();
        abort_unless($isMine, 403);
    }

    public function index(Member $member)
    {
        $coach = $this->getCoach();
        $this->verifyMemberBelongsToCoach($coach, $member);

        $measurements = BodyMeasurement::where('member_id', $member->id)
            ->orderBy('measured_at', 'desc')
            ->paginate(15);

        return view('coach.body_measurements.index', compact('member', 'measurements'));
    }

    public function create(Member $member)
    {
        $coach = $this->getCoach();
        $this->verifyMemberBelongsToCoach($coach, $member);

        return view('coach.body_measurements.create', compact('member'));
    }

    public function store(Request $request, Member $member)
    {
        $coach = $this->getCoach();
        $this->verifyMemberBelongsToCoach($coach, $member);

        $validated = $request->validate([
            'weight' => 'nullable|numeric|min:20|max:300',
            'height' => 'nullable|numeric|min:50|max:250',
            'muscle_mass' => 'nullable|numeric|min:0|max:200',
            'body_fat_percentage' => 'nullable|numeric|min:0|max:70',
            'measured_at' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['member_id'] = $member->id;
        $validated['coach_id'] = $coach->id;

        BodyMeasurement::create($validated);

        return redirect()
            ->route('coach.members.measurements.index', $member)
            ->with('success', __('messages.measurements.saved'));
    }
}
