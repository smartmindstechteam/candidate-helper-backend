@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <h2 class="text-2xl font-bold">Dashboard</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold">Total Candidates</h3>
            <p class="text-3xl font-bold text-blue-600 mt-4">{{ $totalCandidates ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold">Approved</h3>
            <p class="text-3xl font-bold text-green-600 mt-4">{{ $approved ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold">Pending</h3>
            <p class="text-3xl font-bold text-yellow-600 mt-4">{{ $pending ?? 0 }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Recent Candidates</h3>
        <table class="w-full table-auto">
            <thead>
                <tr class="text-left text-sm text-gray-600">
                    <th class="p-2">Name</th>
                    <th class="p-2">Email</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentCandidates ?? [] as $c)
                <tr class="border-t">
                    <td class="p-2">{{ $c->name }}</td>
                    <td class="p-2">{{ $c->email }}</td>
                    <td class="p-2">{{ $c->status }}</td>
                    <td class="p-2">
                        <a href="{{ route('candidates.show', $c->id) }}" class="text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
                @empty
                <tr><td class="p-4" colspan="4">No candidates yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
