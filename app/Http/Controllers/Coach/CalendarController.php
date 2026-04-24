<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index()
    {
        return view('coach.calendar.index');
    }

    public function events(Request $request)
    {
        $coach = Auth::user()->coach;

        $query = TrainingSession::with(['trainingProgram'])
            ->where('coach_id', $coach->id);

        if ($request->filled('start')) {
            $query->where('date', '>=', $request->start);
        }
        if ($request->filled('end')) {
            $query->where('date', '<=', $request->end);
        }

        $sessions = $query->get();

        $events = $sessions->map(function ($session) {
            $colors = [
                'scheduled' => ['bg' => '#F97316', 'border' => '#EA580C'],
                'completed' => ['bg' => '#10B981', 'border' => '#059669'],
                'cancelled' => ['bg' => '#EF4444', 'border' => '#DC2626'],
            ];
            $color = $colors[$session->status] ?? $colors['scheduled'];

            return [
                'id' => $session->id,
                'title' => $session->title,
                'start' => $session->date->format('Y-m-d') . 'T' . $session->start_time,
                'end' => $session->date->format('Y-m-d') . 'T' . $session->end_time,
                'backgroundColor' => $color['bg'],
                'borderColor' => $color['border'],
                'url' => route('coach.sessions.show', $session->id),
                'extendedProps' => [
                    'program' => $session->trainingProgram?->name ?? '—',
                    'status' => $session->status,
                ],
            ];
        });

        return response()->json($events);
    }
}
