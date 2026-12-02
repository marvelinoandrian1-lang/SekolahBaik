@extends('layouts.guest')

@section('title', '404 - Halaman tidak ditemukan')

@section('content')
    <x-error-page
        status="404"
        title="Halaman tidak ditemukan"
        message="Halaman yang Anda cari mungkin sudah dipindahkan atau alamatnya tidak tepat."
    />
@endsection
