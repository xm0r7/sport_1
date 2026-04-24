<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\BodyMeasurement;
use App\Models\Coach;
use App\Models\CoachingNote;
use App\Models\Member;
use App\Models\TrainingGoal;
use Illuminate\Support\Facades\Auth;

class MemberProgressController extends Controller
{
    public function show(Member $member)
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        $isMine = \DB::table('program_member')
            ->join('training_programs', 'program_member.training_program_id', '=', 'training_programs.id')
            ->where('training_programs.coach_id', $coach->id)
            ->where('program_member.member_id', $member->id)
            ->exists();
        abort_unless($isMine, 403);

        $measurements = BodyMeasurement::where('member_id', $member->id)
            ->orderBy('measured_at', 'asc')
            ->get();

        $latestMeasurement = $measurements->last();

        $goals = TrainingGoal::where('member_id', $member->id)
            ->orderByRaw("FIELD(status, 'active', 'achieved', 'cancelled')")
            ->get();

        $totalSessions = $member->trainingSessions()
            ->where('coach_id', $coach->id)
            ->count();
        $attendedSessions = $member->trainingSessions()
            ->where('coach_id', $coach->id)
            ->wherePivot('attended', 'yes')
            ->count();
        $attendanceRate = $totalSessions > 0 ? round(($attendedSessions / $totalSessions) * 100, 1) : 0;

        $notes = CoachingNote::where('coach_id', $coach->id)
            ->where('member_id', $member->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Chart data
        $chartLabels = $measurements->pluck('measured_at')->map(fn($d) => $d->format('Y-m-d'))->values();
        $chartWeight = $measurements->pluck('weight')->values();
        $chartBodyFat = $measurements->pluck('body_fat_percentage')->values();
        $chartMuscleMass = $measurements->pluck('muscle_mass')->values();

        return view('coach.member_progress.show', compact(
            'member', 'measurements', 'latestMeasurement', 'goals',
            'totalSessions', 'attendedSessions', 'attendanceRate', 'notes',
            'chartLabels', 'chartWeight', 'chartBodyFat', 'chartMuscleMass'
        ));
    }
}
