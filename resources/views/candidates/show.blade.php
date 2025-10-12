@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold">Candidate: {{ $candidate->name }}</h2>
        <a href="{{ route('candidates.index') }}" class="text-sm text-gray-600 hover:underline">Back to list</a>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="col-span-2">
                <p><strong>Email:</strong> {{ $candidate->email }}</p>
                <p><strong>Phone:</strong> {{ $candidate->phone }}</p>
                <p><strong>Applied:</strong> {{ $candidate->applied_at }}</p>
                <p class="mt-4"><strong>Notes:</strong><br />{{ $candidate->notes }}</p>
            </div>
            <div>
                <div class="bg-gray-50 p-4 rounded">
                    <h4 class="font-semibold">Status</h4>
                    <p class="mt-2">{{ $candidate->status }}</p>
                    <div class="mt-4">
                        <a href="#" class="block bg-green-600 text-white px-3 py-2 rounded text-center">Approve</a>
                        <a href="#" class="block mt-2 bg-yellow-500 text-white px-3 py-2 rounded text-center">Mark Pending</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
