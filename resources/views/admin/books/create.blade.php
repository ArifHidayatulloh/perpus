@extends('layouts.admin')

@section('page-title','Tambah Buku Baru')

@section('admin-content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.books.store') }}" class="bg-white rounded-lg shadow p-8">
        @csrf
        @include('admin.books.form', ['kelasOptions' => $kelasOptions, 'jenisOptions' => $jenisOptions])
        <div class="mt-6">
            <button class="bg-green-600 text-white px-4 py-2">Simpan</button>
        </div>
    </form>
</div>
@endsection
