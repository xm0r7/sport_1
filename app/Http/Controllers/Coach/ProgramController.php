<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\TrainingProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        $query = TrainingProgram::where('coach_id', $coach->id)
            ->withCount(['members', 'sessions']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $programs = $query->orderBy('start_date', 'desc')->paginate(15)->withQueryString();

        return view('coach.programs.index', compact('programs'));
    }

    public function show(TrainingProgram $program)
    {
        $coach = Coach::where('user_id', Auth::id())->first();
        abort_unless($program->coach_id === $coach->id, 403);

        $program->load(['members', 'sessions' => function ($q) {
            $q->orderBy('date', 'desc');
        }]);

        return view('coach.programs.show', compact('program'));
    }
}
