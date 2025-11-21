@extends('layouts.admin')

@section('page-title','Dashboard')

@section('admin-content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded p-4 shadow">Total Kunjungan: 0</div>
    <div class="bg-white rounded p-4 shadow">Peminjaman Aktif: 0</div>
    <div class="bg-white rounded p-4 shadow">Terlambat: 0</div>
</div>
@endsection
