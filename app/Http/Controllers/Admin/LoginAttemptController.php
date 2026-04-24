<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginAttempt;
use Illuminate\Http\Request;

class LoginAttemptController extends Controller
{
    public function index(Request $request)
    {
        $query = LoginAttempt::query()->orderByDesc('attempted_at');

        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->input('email') . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('attempted_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('attempted_at', '<=', $request->input('date_to'));
        }

        $attempts = $query->paginate(25)->withQueryString();

        $stats = [
            'total'   => LoginAttempt::count(),
            'success' => LoginAttempt::where('status', 'success')->count(),
            'failed'  => LoginAttempt::where('status', 'failed')->count(),
            'locked'  => LoginAttempt::where('status', 'locked')->count(),
        ];

        return view('admin.login_attempts.index', compact('attempts', 'stats'));
    }
}
