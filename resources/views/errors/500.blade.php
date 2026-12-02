@extends('layouts.guest')

@section('title', '500 - Terjadi kesalahan')

@section('content')
    <x-error-page
        status="500"
        title="Terjadi kesalahan"
        message="Maaf, ada kendala pada server. Silakan coba beberapa saat lagi."
    />
@endsection
