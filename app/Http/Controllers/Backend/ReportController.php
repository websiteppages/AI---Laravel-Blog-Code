<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PostReport;
use App\Services\Admin\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    public function index(Request $request)
    {
        return view('admin.reports.index', [
            'reports' => $this->reportService->getPaginated(
                $request->only(['status', 'reason'])
            ),
            'pending' => $this->reportService->getPendingCount(),
            'stats'   => $this->reportService->getStats(),
        ]);
    }

    public function show(PostReport $report)
    {
        return view('admin.reports.show', [
            'report' => $this->reportService->findById($report->id),
        ]);
    }

    public function update(Request $request, PostReport $report)
    {
        $request->validate([
            'status'      => ['required', 'in:pending,reviewed,dismissed,actioned'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->reportService->update(
            $report,
            $request->only(['status', 'admin_notes']),
            $request->boolean('archive_post')
        );

        return back()->with('success', 'Report updated.');
    }

    public function destroy(PostReport $report)
    {
        $this->reportService->delete($report);
        return back()->with('success', 'Report deleted.');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'status'       => ['required', 'in:pending,reviewed,dismissed,actioned'],
            'report_ids'   => ['required', 'array'],
            'report_ids.*' => ['integer', 'exists:post_reports,id'],
        ]);

        $count = $this->reportService->bulkUpdate(
            $request->input('report_ids'),
            $request->input('status')
        );

        return back()->with('success', "{$count} reports updated.");
    }
}
