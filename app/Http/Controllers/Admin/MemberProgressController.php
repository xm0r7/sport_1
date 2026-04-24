<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BodyMeasurement;
use App\Models\CoachingNote;
use App\Models\Member;
use App\Models\TrainingGoal;

class MemberProgressController extends Controller
{
    public function show(Member $member)
    {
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

        $notes = CoachingNote::where('member_id', $member->id)
            ->with('coach')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $chartLabels = $measurements->pluck('measured_at')->map(fn($d) => $d->format('Y-m-d'))->values();
        $chartWeight = $measurements->pluck('weight')->values();
        $chartBodyFat = $measurements->pluck('body_fat_percentage')->values();
        $chartMuscleMass = $measurements->pluck('muscle_mass')->values();

        return view('admin.member_progress.show', compact(
            'member', 'measurements', 'latestMeasurement', 'goals',
            'totalSessions', 'attendedSessions', 'attendanceRate', 'notes',
            'chartLabels', 'chartWeight', 'chartBodyFat', 'chartMuscleMass'
        ));
    }
}
