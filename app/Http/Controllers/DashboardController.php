<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function student(Request $request): View
    {
        $user = $request->user();
        $ownReports = Report::query()
            ->visibleTo($user)
            ->where('reporter_user_id', $user->getKey());
        $statusCounts = collect(ReportStatus::cases())
            ->mapWithKeys(fn (ReportStatus $status): array => [
                $status->value => (clone $ownReports)->where('status', $status->value)->count(),
            ]);
        $recentReports = (clone $ownReports)
            ->with(['room.building'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('dashboard.student', [
            'totalCount' => (clone $ownReports)->count(),
            'statusCounts' => $statusCounts,
            'recentReports' => $recentReports,
        ]);
    }

    public function admin(): View
    {
        return view('dashboard.index', ['title' => 'Dashboard admin']);
    }
}
