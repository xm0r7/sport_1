<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        $query = TrainingSession::where('coach_id', $coach->id)
            ->with(['trainingProgram', 'members']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sessions = $query->orderBy('date', 'desc')->paginate(10)->withQueryString();

        return view('coach.attendance.index', compact('sessions'));
    }

    public function update(Request $request, TrainingSession $session)
    {
        $coach = Coach::where('user_id', Auth::id())->first();
        abort_unless($session->coach_id === $coach->id, 403);

        $request->validate([
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:yes,no,pending',
        ]);

        $sessionMemberIds = $session->members()->pluck('members.id')->toArray();

        foreach ($request->attendance as $memberId => $status) {
            if (!in_array((int) $memberId, $sessionMemberIds)) {
                continue;
            }

            DB::table('session_member')
                ->where('training_session_id', $session->id)
                ->where('member_id', $memberId)
                ->update(['attended' => $status]);
        }

        return back()->with('success', __('messages.attendance.updated_success'));
    }
}
