<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemErrorLog;
use Illuminate\Http\Request;

class SystemErrorLogController extends Controller
{
    public function index(Request $request)
    {
        $query = SystemErrorLog::query()->orderByDesc('occurred_at');

        if ($request->filled('level')) {
            $query->where('level', $request->input('level'));
        }

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where('message', 'like', '%' . $keyword . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('occurred_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('occurred_at', '<=', $request->input('date_to'));
        }

        $errors = $query->paginate(25)->withQueryString();

        $stats = [
            'total'      => SystemErrorLog::count(),
            'today'      => SystemErrorLog::whereDate('occurred_at', today())->count(),
            'this_week'  => SystemErrorLog::where('occurred_at', '>=', now()->startOfWeek())->count(),
        ];

        return view('admin.system_error_logs.index', compact('errors', 'stats'));
    }

    public function show(SystemErrorLog $systemErrorLog)
    {
        return view('admin.system_error_logs.show', compact('systemErrorLog'));
    }
}
