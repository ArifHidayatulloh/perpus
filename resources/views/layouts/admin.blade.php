@extends('layouts.app')

@section('content')
<div class="flex">
    <x-admin.sidebar />
    <div class="flex-1 p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold">@yield('page-title', 'Admin')</h1>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <x-button class="bg-red-600 text-white">Logout</x-button>
            </form>
        </div>

        <div>
            @yield('admin-content')
        </div>
    </div>
</div>
@endsection
