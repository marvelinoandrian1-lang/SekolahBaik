<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $roleId = $request->query('role_id');
        $selectedRoleId = is_string($roleId) && ctype_digit($roleId) ? $roleId : null;
        $roles = Role::query()->orderBy('name')->get();

        $users = User::query()
            ->with('role')
            ->when($selectedRoleId !== null, fn (Builder $query) => $query->where('role_id', $selectedRoleId))
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('users', 'roles', 'selectedRoleId'));
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(),
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::query()->create($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $attributes = $request->validated();

        if (blank($attributes['password'] ?? null)) {
            unset($attributes['password']);
        }

        $user->update($attributes);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->is($user)) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        if ($this->isInUse($user)) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun tidak dapat dihapus karena masih digunakan oleh data lain.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }

    private function isInUse(User $user): bool
    {
        return $user->rayons()->exists()
            || $user->roomsAsPenanggungJawab()->exists()
            || $user->reports()->exists()
            || $user->statusHistoryChanges()->exists()
            || $user->reportAssignmentsReceived()->exists()
            || $user->reportAssignmentsMade()->exists()
            || $user->reportAttachmentsUploaded()->exists();
    }
}
