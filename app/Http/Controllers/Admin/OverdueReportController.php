<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OverdueReportController extends Controller
{
    public function index(Request $request): View
    {
        $subscriptions = Subscription::query()
            ->with(['member', 'subscriptionType', 'payments', 'refunds'])
            ->where('status', '!=', 'cancelled')
            ->get()
            ->filter(function ($sub) {
                return $sub->remaining > 0 && $sub->end_date && $sub->end_date->isPast();
            })
            ->map(function ($sub) {
                $sub->overdue_days = now()->diffInDays($sub->end_date);
                return $sub;
            });

        // Compute summary from FULL (unfiltered) collection
        $totalOverdue = $subscriptions->sum('remaining');
        $overdueCount = $subscriptions->count();

        $aging = [
            '0-30'  => $subscriptions->where('overdue_days', '<=', 30)->count(),
            '31-60' => $subscriptions->filter(fn($s) => $s->overdue_days >= 31 && $s->overdue_days <= 60)->count(),
            '60+'   => $subscriptions->where('overdue_days', '>', 60)->count(),
        ];

        // Apply aging filter AFTER computing totals
        if ($request->input('aging')) {
            $subscriptions = $subscriptions->filter(function ($sub) use ($request) {
                return match ($request->input('aging')) {
                    '0-30'  => $sub->overdue_days >= 0 && $sub->overdue_days <= 30,
                    '31-60' => $sub->overdue_days >= 31 && $sub->overdue_days <= 60,
                    '60+'   => $sub->overdue_days > 60,
                    default => true,
                };
            });
        }

        return view('admin.reports.overdue', [
            'subscriptions' => $subscriptions->sortByDesc('remaining'),
            'totalOverdue'  => $totalOverdue,
            'overdueCount'  => $overdueCount,
            'aging'         => $aging,
            'filters'       => $request->all(),
        ]);
    }
}
