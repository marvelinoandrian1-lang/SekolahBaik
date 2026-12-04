<?php

namespace App\Http\Controllers\Petugas;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Services\ExcelExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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

    public function export(Request $request, ExcelExportService $excelExportService): BinaryFileResponse
    {
        $user = $request->user();
        $reports = Report::query()
            ->whereHas('activeAssignment', fn (Builder $query) => $query->where('assigned_to_user_id', $user->getKey()))
            ->with(['category', 'reporter', 'room.building', 'item', 'activeAssignment.assignedBy'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $rows = $reports->values()->map(fn (Report $report, int $index): array => [
            $index + 1,
            $report->code,
            $report->title,
            $report->category->name,
            $report->reporter->name,
            $report->room->building->name,
            $report->room->name,
            $report->item ? $report->item->name.' ('.$report->item->inventory_code.')' : '—',
            $report->status->label(),
            $report->created_at->format('d/m/Y H:i'),
            $report->activeAssignment?->assigned_at?->format('d/m/Y H:i') ?? '—',
            $report->activeAssignment?->assignedBy?->name ?? '—',
        ]);

        return $excelExportService->download(
            filename: 'penugasan-petugas-'.now()->format('Y-m-d').'.xlsx',
            sheetName: 'Penugasan Saya',
            headers: ['No', 'Kode Laporan', 'Judul', 'Kategori', 'Pelapor', 'Gedung', 'Ruangan', 'Barang', 'Status', 'Tanggal Laporan', 'Tanggal Ditugaskan', 'Ditugaskan Oleh'],
            rows: $rows,
            columnWidths: [
                1 => 6.0,
                2 => 16.0,
                3 => 28.0,
                4 => 18.0,
                5 => 22.0,
                6 => 18.0,
                7 => 18.0,
                8 => 26.0,
                9 => 14.0,
                10 => 18.0,
                11 => 18.0,
                12 => 22.0,
            ],
        );
    }
}
