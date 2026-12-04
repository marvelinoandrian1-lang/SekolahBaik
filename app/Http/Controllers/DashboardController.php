<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\Report;
use Carbon\Carbon;
use Carbon\CarbonInterface;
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
        $rawStatusCounts = Report::query()
            ->selectRaw('status, COUNT(*) AS aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statusCounts = collect(ReportStatus::cases())
            ->mapWithKeys(fn (ReportStatus $status): array => [
                $status->value => (int) $rawStatusCounts->get($status->value, 0),
            ]);

        $totalReports = $statusCounts->sum();
        $completedCount = (int) $statusCounts->get(ReportStatus::Selesai->value, 0);
        $completionRate = $totalReports > 0
            ? round(($completedCount / $totalReports) * 100, 1)
            : 0.0;

        $unassignedCount = Report::query()
            ->where('status', ReportStatus::Baru->value)
            ->whereDoesntHave('activeAssignment')
            ->count();

        $weekStart = Carbon::now()->startOfWeek(CarbonInterface::MONDAY);
        $weekEnd = Carbon::now()->endOfWeek(CarbonInterface::SUNDAY);

        $weeklyReports = Report::query()
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->get(['id', 'created_at']);

        $dailyCountsByDate = $weeklyReports
            ->groupBy(fn (Report $report): string => $report->created_at->format('Y-m-d'))
            ->map->count();

        $dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $weeklyLabels = [];
        $weeklyData = [];

        for ($offset = 0; $offset < 7; $offset++) {
            $day = $weekStart->copy()->addDays($offset);
            $weeklyLabels[] = $dayNames[$offset].', '.$day->format('d/m');
            $weeklyData[] = (int) $dailyCountsByDate->get($day->format('Y-m-d'), 0);
        }

        $weeklyTotal = array_sum($weeklyData);

        $statusBreakdown = collect(ReportStatus::cases())
            ->map(function (ReportStatus $status) use ($statusCounts, $totalReports): array {
                $count = (int) $statusCounts->get($status->value, 0);
                $percentage = $totalReports > 0 ? round(($count / $totalReports) * 100, 1) : 0.0;

                return [
                    'key' => $status->value,
                    'label' => $status->label(),
                    'count' => $count,
                    'percentage' => $percentage,
                ];
            })
            ->values();

        $categoryStats = Category::query()
            ->withCount('reports')
            ->orderByDesc('reports_count')
            ->orderBy('name')
            ->get(['id', 'name']);

        $chartData = [
            'weekly' => [
                'labels' => $weeklyLabels,
                'counts' => $weeklyData,
                'total' => $weeklyTotal,
                'range' => $weekStart->format('d M').' – '.$weekEnd->format('d M Y'),
            ],
            'status' => [
                'labels' => $statusBreakdown->pluck('label')->all(),
                'counts' => $statusBreakdown->pluck('count')->all(),
                'percentages' => $statusBreakdown->pluck('percentage')->all(),
                'total' => $totalReports,
            ],
            'categories' => [
                'labels' => $categoryStats->pluck('name')->all(),
                'counts' => $categoryStats->pluck('reports_count')->map(fn ($count): int => (int) $count)->all(),
            ],
        ];

        return view('dashboard.index', [
            'title' => 'Dashboard admin',
            'totalReports' => $totalReports,
            'weeklyTotal' => $weeklyTotal,
            'unassignedCount' => $unassignedCount,
            'completionRate' => $completionRate,
            'statusCounts' => $statusCounts,
            'statusBreakdown' => $statusBreakdown,
            'chartData' => $chartData,
        ]);
    }
}
