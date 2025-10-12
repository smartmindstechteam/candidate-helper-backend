@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold">Profile</h2>
<div class="bg-white rounded-xl shadow p-6 mt-4">
    <form method="POST" action="#">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm">Name</label>
                <input type="text" name="name" value="{{ Auth::user()->name ?? '' }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm">Email</label>
                <input type="email" name="email" value="{{ Auth::user()->email ?? '' }}" class="w-full border rounded px-3 py-2">
            </div>
        </div>
        <div class="mt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
        </div>
    </form>
</div>
@endsection
