@extends('layouts.guest')

@section('title', '403 - Akses ditolak')

@section('content')
    <x-error-page
        status="403"
        title="Akses ditolak"
        message="Maaf, akun Anda tidak memiliki izin untuk membuka halaman ini."
    />
@endsection
