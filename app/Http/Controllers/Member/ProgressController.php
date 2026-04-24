<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\BodyMeasurement;
use App\Models\Member;
use App\Models\TrainingGoal;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    public function index()
    {
        $member = Member::where('user_id', Auth::id())->first();
        if (!$member) {
            return redirect()->route('member.dashboard')->with('error', __('messages.members.profile_missing'));
        }

        $measurements = BodyMeasurement::where('member_id', $member->id)
            ->orderBy('measured_at', 'asc')
            ->get();

        $latestMeasurement = $measurements->last();

        $goals = TrainingGoal::where('member_id', $member->id)
            ->orderByRaw("FIELD(status, 'active', 'achieved', 'cancelled')")
            ->get();

        $totalSessions = $member->trainingSessions()->count();
        $attendedSessions = $member->trainingSessions()
            ->wherePivot('attended', 'yes')
            ->count();
        $attendanceRate = $totalSessions > 0 ? round(($attendedSessions / $totalSessions) * 100, 1) : 0;

        $chartLabels = $measurements->pluck('measured_at')->map(fn($d) => $d->format('Y-m-d'))->values();
        $chartWeight = $measurements->pluck('weight')->values();
        $chartBodyFat = $measurements->pluck('body_fat_percentage')->values();
        $chartMuscleMass = $measurements->pluck('muscle_mass')->values();

        return view('member.progress.index', compact(
            'member', 'measurements', 'latestMeasurement', 'goals',
            'totalSessions', 'attendedSessions', 'attendanceRate',
            'chartLabels', 'chartWeight', 'chartBodyFat', 'chartMuscleMass'
        ));
    }
}
