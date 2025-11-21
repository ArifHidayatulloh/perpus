@extends('layouts.app')

@section('content')
<div class="container mx-auto py-12 text-center">
    <div class="text-6xl">✅</div>
    <h2 class="text-2xl font-semibold mt-4">Terima kasih!</h2>
    <p class="mt-2">Data Anda telah disimpan.</p>
    <p class="mt-4"><a href="{{ route('kiosk.home') ?? url('/') }}" class="text-blue-600">Kembali ke Beranda</a></p>
</div>
@endsection
