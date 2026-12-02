<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoomRequest;
use App\Http\Requests\Admin\UpdateRoomRequest;
use App\Models\Building;
use App\Models\Rayon;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $buildingId = $request->query('building_id');
        $selectedBuildingId = is_string($buildingId) && ctype_digit($buildingId) ? $buildingId : null;

        return view('admin.rooms.index', [
            'rooms' => Room::query()
                ->with(['building', 'rayon.pembimbing', 'pj'])
                ->when($selectedBuildingId !== null, fn (Builder $query) => $query->where('building_id', $selectedBuildingId))
                ->orderBy('name')
                ->get(),
            'buildings' => Building::query()->orderBy('name')->get(),
            'selectedBuildingId' => $selectedBuildingId,
        ]);
    }

    public function create(): View
    {
        return view('admin.rooms.form', [
            'room' => new Room,
            'buildings' => Building::query()->orderBy('name')->get(),
            'rayons' => Rayon::query()->orderBy('name')->get(),
            'teachers' => $this->teachers(),
        ]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        Room::query()->create($this->roomAttributes($request->validated()));

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.form', [
            'room' => $room,
            'buildings' => Building::query()->orderBy('name')->get(),
            'rayons' => Rayon::query()->orderBy('name')->get(),
            'teachers' => $this->teachers(),
        ]);
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($this->roomAttributes($request->validated()));

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->items()->exists() || $room->reports()->exists()) {
            return redirect()
                ->route('admin.rooms.index')
                ->with('error', 'Ruangan tidak dapat dihapus karena masih digunakan oleh barang atau laporan.');
        }

        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }

    /**
     * @return array<string, int|string|null>
     */
    private function roomAttributes(array $attributes): array
    {
        $assignmentMethod = $attributes['assignment_method'];
        unset($attributes['assignment_method']);

        $attributes['rayon_id'] = $assignmentMethod === 'rayon' ? ($attributes['rayon_id'] ?? null) : null;
        $attributes['pj_user_id'] = $assignmentMethod === 'guru' ? ($attributes['pj_user_id'] ?? null) : null;

        return $attributes;
    }

    /**
     * @return Collection<int, User>
     */
    private function teachers(): Collection
    {
        return User::query()
            ->whereHas('role', fn (Builder $query) => $query->where('name', 'Guru'))
            ->orderBy('name')
            ->get();
    }
}
