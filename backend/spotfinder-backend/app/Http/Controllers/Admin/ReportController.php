<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = Report::query()->with(['review.place', 'review.user', 'reporter']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return view('admin.reports.index', [
            'reports' => $query->latest()->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function handle(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:reviewed,dismissed,open'],
        ]);

        $report->update([
            'status' => $data['status'],
            'handled_by' => $data['status'] === 'open' ? null : $request->user()->id,
            'handled_at' => $data['status'] === 'open' ? null : now(),
        ]);

        return redirect()->route('admin.reports.index')->with('status', 'Status laporan diperbarui.');
    }
}
