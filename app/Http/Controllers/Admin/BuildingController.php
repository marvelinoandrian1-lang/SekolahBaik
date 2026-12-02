<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBuildingRequest;
use App\Http\Requests\Admin\UpdateBuildingRequest;
use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(): View
    {
        return view('admin.buildings.index', [
            'buildings' => Building::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.buildings.form', ['building' => new Building()]);
    }

    public function store(StoreBuildingRequest $request): RedirectResponse
    {
        Building::query()->create($request->validated());

        return redirect()
            ->route('admin.buildings.index')
            ->with('success', 'Gedung berhasil ditambahkan.');
    }

    public function edit(Building $building): View
    {
        return view('admin.buildings.form', ['building' => $building]);
    }

    public function update(UpdateBuildingRequest $request, Building $building): RedirectResponse
    {
        $building->update($request->validated());

        return redirect()
            ->route('admin.buildings.index')
            ->with('success', 'Gedung berhasil diperbarui.');
    }

    public function destroy(Building $building): RedirectResponse
    {
        if ($building->rooms()->exists()) {
            return redirect()
                ->route('admin.buildings.index')
                ->with('error', 'Gedung tidak dapat dihapus karena masih digunakan oleh ruangan.');
        }

        $building->delete();

        return redirect()
            ->route('admin.buildings.index')
            ->with('success', 'Gedung berhasil dihapus.');
    }
}
