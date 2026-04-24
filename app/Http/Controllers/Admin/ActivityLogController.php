<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\ActivityLogsExport;
use App\Models\ActivityLog;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with('user')->orderBy('id', 'desc')->paginate(20);

        return view('admin.activity_logs.index', compact('logs'));
    }

    public function exportExcel()
    {
        logActivity('export_excel', 'تصدير سجل النشاطات بصيغة Excel');

        return Excel::download(new ActivityLogsExport, 'activity_logs.xlsx');
    }

    public function exportPdf()
    {
        logActivity('export_pdf', 'تصدير سجل النشاطات بصيغة PDF');

        $logs = ActivityLog::with('user')->latest()->get();

        $html = view('admin.activity_logs.pdf', compact('logs'))->render();

        $mpdf = new Mpdf([
            'mode'           => 'utf-8',
            'format'         => 'A4-L',
            'directionality' => 'rtl',
            'default_font'   => 'cairo',
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('activity_logs.pdf', 'S'))
            ->header('Content-Type', 'application/pdf');
    }
}
