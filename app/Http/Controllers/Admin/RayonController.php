<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRayonRequest;
use App\Http\Requests\Admin\UpdateRayonRequest;
use App\Models\Rayon;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class RayonController extends Controller
{
    public function index(): View
    {
        return view('admin.rayons.index', [
            'rayons' => Rayon::query()->with('pembimbing')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.rayons.form', [
            'rayon' => new Rayon(),
            'teachers' => $this->teachers(),
        ]);
    }

    public function store(StoreRayonRequest $request): RedirectResponse
    {
        Rayon::query()->create($request->validated());

        return redirect()
            ->route('admin.rayons.index')
            ->with('success', 'Rayon berhasil ditambahkan.');
    }

    public function edit(Rayon $rayon): View
    {
        return view('admin.rayons.form', [
            'rayon' => $rayon,
            'teachers' => $this->teachers(),
        ]);
    }

    public function update(UpdateRayonRequest $request, Rayon $rayon): RedirectResponse
    {
        $rayon->update($request->validated());

        return redirect()
            ->route('admin.rayons.index')
            ->with('success', 'Rayon berhasil diperbarui.');
    }

    public function destroy(Rayon $rayon): RedirectResponse
    {
        if ($rayon->rooms()->exists()) {
            return redirect()
                ->route('admin.rayons.index')
                ->with('error', 'Rayon tidak dapat dihapus karena masih digunakan oleh ruangan.');
        }

        $rayon->delete();

        return redirect()
            ->route('admin.rayons.index')
            ->with('success', 'Rayon berhasil dihapus.');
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
