<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\TrainingSession;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function index()
    {
        $member = Member::where('user_id', Auth::id())->first();

        $sessions = $member->trainingSessions()
            ->with('trainingProgram', 'coach')
            ->orderBy('date', 'desc')
            ->paginate(15);

        return view('member.sessions.index', compact('sessions'));
    }

    public function show(TrainingSession $session)
    {
        $member = Member::where('user_id', Auth::id())->first();

        abort_unless($session->members()->where('member_id', $member->id)->exists(), 403);

        $session->load('trainingProgram', 'coach');

        $pivot = $session->members()
            ->where('member_id', $member->id)
            ->first();
        $attendanceStatus = $pivot?->pivot?->attended ?? 'pending';

        return view('member.sessions.show', compact('session', 'attendanceStatus'));
    }
}
