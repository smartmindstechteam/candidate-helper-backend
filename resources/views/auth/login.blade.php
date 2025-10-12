@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-12 bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-bold mb-4">Login</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-sm">Email</label>
            <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm">Password</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="flex justify-between items-center">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Login</button>
            <a href="{{ route('register') }}" class="text-sm text-blue-600">Register</a>
        </div>
    </form>
</div>
@endsection
