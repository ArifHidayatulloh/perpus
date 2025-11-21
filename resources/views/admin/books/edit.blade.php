@extends('layouts.admin')

@section('page-title','Edit Buku')

@section('admin-content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.books.update', $book) }}" class="bg-white rounded-lg shadow p-8">
        @csrf
        @method('PUT')
        @include('admin.books.form', ['book' => $book, 'kelasOptions' => $kelasOptions, 'jenisOptions' => $jenisOptions])
        <div class="mt-6">
            <button class="bg-blue-600 text-white px-4 py-2">Update</button>
        </div>
    </form>
</div>
@endsection
