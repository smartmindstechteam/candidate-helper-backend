@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Regions</h1>
    <a href="{{ route('regions.create') }}" class="btn btn-primary mb-3">Add Region</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($regions as $region)
            <tr>
                <td>{{ $region->name }}</td>
                <td>{{ $region->latitude }}</td>
                <td>{{ $region->longitude }}</td>
                <td>
                    <a href="{{ route('regions.show', $region->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('regions.edit', $region->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('regions.destroy', $region->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $regions->links() }}
</div>
@endsection
