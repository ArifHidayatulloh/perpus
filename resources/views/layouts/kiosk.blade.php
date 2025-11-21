@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-white">
    <div class="container mx-auto py-8">
        <div class="bg-white rounded shadow p-6">
            @yield('kiosk-content')
        </div>
    </div>
</div>
@endsection
