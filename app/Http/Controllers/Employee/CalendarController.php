<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\TrainingSession;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        return view('employee.calendar.index');
    }

    public function events(Request $request)
    {
        $query = TrainingSession::with(['coach', 'trainingProgram']);

        if ($request->filled('start')) {
            $query->where('date', '>=', $request->start);
        }
        if ($request->filled('end')) {
            $query->where('date', '<=', $request->end);
        }

        $sessions = $query->get();

        $events = $sessions->map(function ($session) {
            $colors = [
                'scheduled' => ['bg' => '#22C55E', 'border' => '#16A34A'],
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
                'extendedProps' => [
                    'coach' => $session->coach?->full_name ?? '—',
                    'program' => $session->trainingProgram?->name ?? '—',
                    'status' => $session->status,
                ],
            ];
        });

        return response()->json($events);
    }
}
