<?php

namespace App\Http\Middleware;

use App\Models\Coach;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureCoachProfile
{
    public function handle(Request $request, Closure $next)
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        if (!$coach) {
            return redirect()->route('coach.dashboard')
                ->with('error', 'لم يتم العثور على ملف المدرب الخاص بك. يرجى التواصل مع الإدارة.');
        }

        $request->attributes->set('coach', $coach);

        return $next($request);
    }
}
