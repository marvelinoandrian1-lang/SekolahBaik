<?php

namespace App\Http\Controllers\Petugas;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $statusCounts = Report::query()
            ->selectRaw('status, COUNT(*) AS aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('reports.work-queue', [
            'title' => 'Dashboard petugas',
            'subtitle' => 'Pantau seluruh laporan dan tindak lanjuti yang ditugaskan kepada Anda.',
            'reports' => Report::query()
                ->with(['category', 'reporter', 'room.building', 'activeAssignment.assignedTo'])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'rooms' => Room::query()->with('building')->orderBy('building_id')->orderBy('name')->get(),
            'statusCounts' => collect(ReportStatus::cases())
                ->mapWithKeys(fn (ReportStatus $status): array => [
                    $status->value => (int) $statusCounts->get($status->value, 0),
                ]),
            'assignedUserId' => (string) $request->user()->getKey(),
        ]);
    }
}
