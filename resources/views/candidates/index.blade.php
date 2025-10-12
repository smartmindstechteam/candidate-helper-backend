@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold">Candidates</h2>
        <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded">New Candidate</a>
    </div>

    <div class="bg-white rounded-xl shadow p-4">
        <table class="w-full table-auto">
            <thead>
                <tr class="text-left text-sm text-gray-600">
                    <th class="p-2">#</th>
                    <th class="p-2">Name</th>
                    <th class="p-2">Phone</th>
                    <th class="p-2">Applied</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($candidates ?? [] as $i => $candidate)
                <tr class="border-t">
                    <td class="p-2">{{ $i + 1 }}</td>
                    <td class="p-2">{{ $candidate->name }}</td>
                    <td class="p-2">{{ $candidate->phone }}</td>
                    <td class="p-2">{{ $candidate->applied_at }}</td>
                    <td class="p-2">{{ $candidate->status }}</td>
                    <td class="p-2">
                        <a href="{{ route('candidates.show', $candidate->id) }}" class="text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
                @empty
                <tr><td class="p-4" colspan="6">No candidates found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
