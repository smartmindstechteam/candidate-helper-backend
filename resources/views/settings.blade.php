@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold">Settings</h2>
<div class="bg-white rounded-xl shadow p-6 mt-4">
    <form method="POST" action="#">
        @csrf
        <div class="mb-4">
            <label class="block text-sm">Application name</label>
            <input type="text" name="app_name" value="{{ config('app.name') }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="flex justify-end">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Save settings</button>
        </div>
    </form>
</div>
@endsection
