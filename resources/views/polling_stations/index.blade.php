@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Polling Stations</h1>
    <a href="{{ route('polling_stations.create') }}" class="btn btn-primary mb-3">Add Polling Station</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>District</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pollingStations as $station)
            <tr>
                <td>{{ $station->name }}</td>
                <td>{{ $station->district->name ?? 'N/A' }}</td>
                <td>{{ $station->latitude }}</td>
                <td>{{ $station->longitude }}</td>
                <td>
                    <a href="{{ route('polling_stations.show', $station->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('polling_stations.edit', $station->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('polling_stations.destroy', $station->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this polling station?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $pollingStations->links() }}
</div>
@endsection
