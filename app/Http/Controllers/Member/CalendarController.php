<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index()
    {
        return view('member.calendar.index');
    }

    public function events(Request $request)
    {
        $member = Auth::user()->member;

        $query = TrainingSession::with(['coach', 'trainingProgram'])
            ->whereHas('members', function ($q) use ($member) {
                $q->where('members.id', $member->id);
            });

        if ($request->filled('start')) {
            $query->where('date', '>=', $request->start);
        }
        if ($request->filled('end')) {
            $query->where('date', '<=', $request->end);
        }

        $sessions = $query->get();

        $events = $sessions->map(function ($session) {
            $colors = [
                'scheduled' => ['bg' => '#06B6D4', 'border' => '#0891B2'],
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
                'url' => route('member.sessions.show', $session->id),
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
