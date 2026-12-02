@extends('layouts.guest')

@section('title', '419 - Sesi kedaluwarsa')

@section('content')
    <x-error-page
        status="419"
        title="Sesi kedaluwarsa"
        message="Sesi Anda sudah berakhir. Silakan kembali dan kirim ulang formulir."
    />
@endsection
