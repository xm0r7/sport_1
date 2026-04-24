<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\TrainingProgram;
use App\Models\TrainingSession;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        if (!$coach) {
            return view('coach.dashboard', [
                'coach' => null,
                'totalPrograms' => 0,
                'totalSessions' => 0,
                'totalMembers' => 0,
                'upcomingSessions' => 0,
                'completedSessions' => 0,
                'recentSessions' => collect(),
            ]);
        }

        // Generate session alerts for this coach
        NotificationService::generateSessionAlerts();

        $totalPrograms = TrainingProgram::where('coach_id', $coach->id)->count();
        $totalSessions = TrainingSession::where('coach_id', $coach->id)->count();

        $totalMembers = \DB::table('program_member')
            ->join('training_programs', 'program_member.training_program_id', '=', 'training_programs.id')
            ->where('training_programs.coach_id', $coach->id)
            ->distinct('program_member.member_id')
            ->count('program_member.member_id');

        $upcomingSessions = TrainingSession::where('coach_id', $coach->id)
            ->where('status', 'scheduled')
            ->where('date', '>=', Carbon::today())
            ->count();

        $completedSessions = TrainingSession::where('coach_id', $coach->id)
            ->where('status', 'completed')
            ->count();

        $recentSessions = TrainingSession::where('coach_id', $coach->id)
            ->with('trainingProgram')
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        return view('coach.dashboard', compact(
            'coach',
            'totalPrograms',
            'totalSessions',
            'totalMembers',
            'upcomingSessions',
            'completedSessions',
            'recentSessions'
        ));
    }
}
