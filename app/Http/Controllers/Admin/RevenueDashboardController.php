<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RevenueDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $year = $request->input('year', now()->year);

        // Monthly revenue (payments grouped by month)
        $monthlyRevenue = Payment::query()
            ->whereYear('payment_date', $year)
            ->selectRaw('MONTH(payment_date) as month, SUM(amount) as total')
            ->groupByRaw('MONTH(payment_date)')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Fill all 12 months
        $revenueByMonth = [];
        for ($m = 1; $m <= 12; $m++) {
            $revenueByMonth[$m] = (float) ($monthlyRevenue[$m] ?? 0);
        }

        // Monthly refunds
        $monthlyRefunds = Refund::query()
            ->where('status', 'approved')
            ->whereYear('processed_at', $year)
            ->selectRaw('MONTH(processed_at) as month, SUM(amount) as total')
            ->groupByRaw('MONTH(processed_at)')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $refundsByMonth = [];
        for ($m = 1; $m <= 12; $m++) {
            $refundsByMonth[$m] = (float) ($monthlyRefunds[$m] ?? 0);
        }

        // Totals
        $totalRevenue = Payment::whereYear('payment_date', $year)->sum('amount');
        $totalRefunds = Refund::where('status', 'approved')->whereYear('processed_at', $year)->sum('amount');
        $netRevenue = $totalRevenue - $totalRefunds;

        // Active subscriptions count
        $activeSubscriptions = Subscription::currentlyActive()->count();

        // Revenue by payment method
        $revenueByMethod = Payment::query()
            ->whereYear('payment_date', $year)
            ->selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method')
            ->toArray();

        // Revenue by subscription type
        $revenueByType = Payment::query()
            ->whereYear('payment_date', $year)
            ->join('subscriptions', 'payments.subscription_id', '=', 'subscriptions.id')
            ->join('subscription_types', 'subscriptions.subscription_type_id', '=', 'subscription_types.id')
            ->selectRaw('subscription_types.name, SUM(payments.amount) as total')
            ->groupBy('subscription_types.name')
            ->pluck('total', 'name')
            ->toArray();

        // Previous year comparison
        $prevYearRevenue = Payment::whereYear('payment_date', $year - 1)->sum('amount');
        $growthPercentage = $prevYearRevenue > 0
            ? round((($totalRevenue - $prevYearRevenue) / $prevYearRevenue) * 100, 1)
            : null;

        // Available years for dropdown
        $availableYears = Payment::selectRaw('DISTINCT YEAR(payment_date) as year')
            ->orderByDesc('year')
            ->pluck('year')
            ->toArray();

        if (!in_array($year, $availableYears)) {
            $availableYears[] = (int) $year;
            rsort($availableYears);
        }

        return view('admin.finance.dashboard', [
            'year'                => $year,
            'revenueByMonth'     => $revenueByMonth,
            'refundsByMonth'     => $refundsByMonth,
            'totalRevenue'       => $totalRevenue,
            'totalRefunds'       => $totalRefunds,
            'netRevenue'         => $netRevenue,
            'activeSubscriptions'=> $activeSubscriptions,
            'revenueByMethod'    => $revenueByMethod,
            'revenueByType'      => $revenueByType,
            'growthPercentage'   => $growthPercentage,
            'availableYears'     => $availableYears,
        ]);
    }
}
