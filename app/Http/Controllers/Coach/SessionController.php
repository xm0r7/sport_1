<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        $query = TrainingSession::where('coach_id', $coach->id)
            ->with('trainingProgram');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sessions = $query->orderBy('date', 'desc')->paginate(15)->withQueryString();

        return view('coach.sessions.index', compact('sessions'));
    }

    public function show(TrainingSession $session)
    {
        $coach = Coach::where('user_id', Auth::id())->first();
        abort_unless($session->coach_id === $coach->id, 403);

        $session->load(['trainingProgram', 'members']);

        return view('coach.sessions.show', compact('session'));
    }

    public function update(Request $request, TrainingSession $session)
    {
        $coach = Coach::where('user_id', Auth::id())->first();
        abort_unless($session->coach_id === $coach->id, 403);

        $request->validate([
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);

        $session->update(['status' => $request->status]);

        return back()->with('success', __('messages.training_sessions.status_updated'));
    }
}
