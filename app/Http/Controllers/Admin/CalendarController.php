<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingSession;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        return view('admin.calendar.index');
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
                'scheduled' => ['bg' => '#3B82F6', 'border' => '#2563EB'],
                'completed' => ['bg' => '#10B981', 'border' => '#059669'],
                'cancelled' => ['bg' => '#EF4444', 'border' => '#DC2626'],
            ];
            $color = $colors[$session->status] ?? $colors['scheduled'];

            return [
                'id' => $session->id,
                'title' => $session->title,
                'start' => $session->date->format('Y-m-d') . 'T' . ($session->start_time ?? '00:00:00'),
                'end'   => $session->date->format('Y-m-d') . 'T' . ($session->end_time   ?? '00:00:00'),
                'backgroundColor' => $color['bg'],
                'borderColor' => $color['border'],
                'url' => route('admin.training-sessions.show', $session->id),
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
