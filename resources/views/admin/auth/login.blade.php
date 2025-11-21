@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-md bg-white rounded shadow p-6">
        <h2 class="text-2xl font-semibold mb-4">Admin Login</h2>
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="mb-3">
                <label class="block text-sm">Username</label>
                <input name="username" class="w-full border p-2" required />
            </div>
            <div class="mb-4">
                <label class="block text-sm">Password</label>
                <input name="password" type="password" class="w-full border p-2" required />
            </div>
            <div class="flex justify-end">
                <button class="bg-blue-600 text-white px-4 py-2">Login</button>
            </div>
        </form>
    </div>
</div>
@endsection
