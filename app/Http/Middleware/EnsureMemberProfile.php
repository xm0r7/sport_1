<?php

namespace App\Http\Middleware;

use App\Models\Member;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureMemberProfile
{
    public function handle(Request $request, Closure $next)
    {
        $member = Member::where('user_id', Auth::id())->first();

        if (!$member) {
            return redirect()->route('member.dashboard')
                ->with('error', 'لم يتم العثور على ملف العضو الخاص بك. يرجى التواصل مع الإدارة.');
        }

        $request->attributes->set('member', $member);

        return $next($request);
    }
}
