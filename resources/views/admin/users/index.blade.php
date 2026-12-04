@extends('layouts.app')

@section('title', 'Akun')

@section('content')
    <x-page-header title="Akun pengguna" subtitle="Kelola akun warga sekolah dan perannya.">
        <div class="sb-page-actions">
            <a class="btn sb-button-export" href="{{ route('admin.users.export', $selectedRoleId !== null ? ['role_id' => $selectedRoleId] : []) }}">
                <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i>Export Excel
            </a>
            <a class="btn sb-button-primary" href="{{ route('admin.users.create') }}">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah akun
            </a>
        </div>
    </x-page-header>

    <x-flash-alert :message="session('error')" type="danger" />

    <section class="sb-crud-card" aria-labelledby="user-list-heading">
        <h2 class="h5 mb-3" id="user-list-heading">Daftar akun</h2>
        <form class="row g-2 align-items-end mb-4" method="GET" action="{{ route('admin.users.index') }}">
            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="role_id">Filter berdasarkan peran</label>
                <select class="form-select" id="role_id" name="role_id">
                    <option value="">Semua peran</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) $selectedRoleId === (string) $role->id)>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary" type="submit">Terapkan</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover" data-datatable>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Peran</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role->name }}</td>
                            <td>
                                <div class="sb-table-actions">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">Ubah</a>
                                    @if (auth()->id() !== $user->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
