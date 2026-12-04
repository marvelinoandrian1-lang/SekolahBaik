<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\ExcelExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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

    public function export(Request $request, ExcelExportService $excelExportService): BinaryFileResponse
    {
        $roleId = $request->query('role_id');
        $selectedRoleId = is_string($roleId) && ctype_digit($roleId) ? $roleId : null;

        $users = User::query()
            ->with('role')
            ->when($selectedRoleId !== null, fn (Builder $query) => $query->where('role_id', $selectedRoleId))
            ->orderBy('name')
            ->get();

        $rows = $users->values()->map(fn (User $user, int $index): array => [
            $index + 1,
            $user->name,
            $user->email,
            $user->role?->name ?? '—',
            $user->created_at?->format('d/m/Y H:i') ?? '—',
        ]);

        return $excelExportService->download(
            filename: 'data-akun-'.now()->format('Y-m-d').'.xlsx',
            sheetName: 'Kelola Akun',
            headers: ['No', 'Nama', 'Email', 'Peran', 'Tanggal Dibuat'],
            rows: $rows,
            columnWidths: [
                1 => 6.0,
                2 => 28.0,
                3 => 32.0,
                4 => 20.0,
                5 => 18.0,
            ],
        );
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
