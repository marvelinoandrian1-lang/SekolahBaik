<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherRoomReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $managedRooms = static function (Builder $query) use ($user): void {
            $query->where('pj_user_id', $user->getKey())
                ->orWhereHas('rayon', fn (Builder $rayonQuery) => $rayonQuery->where('pembimbing_user_id', $user->getKey()));
        };
        $rooms = Room::query()
            ->where($managedRooms)
            ->with('building')
            ->orderBy('building_id')
            ->orderBy('name')
            ->get();
        $reports = Report::query()
            ->visibleTo($user)
            ->whereHas('room', $managedRooms)
            ->with(['reporter', 'room.building', 'item', 'category'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('reports.rooms', [
            'reports' => $reports,
            'rooms' => $rooms,
        ]);
    }
}
