<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\ReportOperationException;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignReportRequest;
use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.work-queue', [
            'title' => 'Semua laporan',
            'subtitle' => 'Tinjau laporan fasilitas dan tugaskan penanganannya.',
            'reports' => Report::query()
                ->with(['category', 'reporter', 'room.building', 'activeAssignment.assignedTo'])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'rooms' => Room::query()->with('building')->orderBy('building_id')->orderBy('name')->get(),
            'statusCounts' => null,
            'assignedUserId' => null,
        ]);
    }

    public function assign(AssignReportRequest $request, Report $report, ReportService $reportService): RedirectResponse
    {
        $petugas = User::query()->findOrFail($request->validated('assigned_to_user_id'));

        try {
            $reportService->assign($report, $request->user(), $petugas);
        } catch (ReportOperationException $exception) {
            return back()
                ->withInput()
                ->withErrors(['assignment' => $exception->getMessage()]);
        }

        return to_route('reports.show', $report)
            ->with('success', 'Petugas berhasil ditugaskan. Riwayat penugasan telah diperbarui.');
    }
}
