<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\CoachingNote;
use App\Models\Member;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function index()
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        $notes = CoachingNote::where('coach_id', $coach->id)
            ->with(['member', 'trainingSession'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('coach.notes.index', compact('notes'));
    }

    public function create()
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        $memberIds = \DB::table('program_member')
            ->join('training_programs', 'program_member.training_program_id', '=', 'training_programs.id')
            ->where('training_programs.coach_id', $coach->id)
            ->pluck('program_member.member_id')
            ->unique();

        $members = Member::whereIn('id', $memberIds)->orderBy('first_name')->get();
        $sessions = TrainingSession::where('coach_id', $coach->id)->orderBy('date', 'desc')->get();

        return view('coach.notes.create', compact('members', 'sessions'));
    }

    public function store(Request $request)
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        $request->validate([
            'member_id' => 'required|exists:members,id',
            'training_session_id' => 'nullable|exists:training_sessions,id',
            'note' => 'required|string|max:2000',
        ]);

        // Verify the member belongs to the coach's programs
        $isMine = \DB::table('program_member')
            ->join('training_programs', 'program_member.training_program_id', '=', 'training_programs.id')
            ->where('training_programs.coach_id', $coach->id)
            ->where('program_member.member_id', $request->member_id)
            ->exists();

        abort_unless($isMine, 403);

        // If session provided, verify it belongs to the coach
        if ($request->training_session_id) {
            $sessionIsMine = TrainingSession::where('id', $request->training_session_id)
                ->where('coach_id', $coach->id)
                ->exists();
            abort_unless($sessionIsMine, 403);
        }

        CoachingNote::create([
            'coach_id' => $coach->id,
            'member_id' => $request->member_id,
            'training_session_id' => $request->training_session_id,
            'note' => $request->note,
        ]);

        return redirect()->route('coach.notes.index')->with('success', __('messages.notes.created'));
    }
}
