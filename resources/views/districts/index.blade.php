@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Districts</h1>
    <a href="{{ route('districts.create') }}" class="btn btn-primary mb-3">Add District</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Region</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($districts as $district)
            <tr>
                <td>{{ $district->name }}</td>
                <td>{{ $district->region->name }}</td>
                <td>{{ $district->latitude }}</td>
                <td>{{ $district->longitude }}</td>
                <td>
                    <a href="{{ route('districts.show', $district->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('districts.edit', $district->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('districts.destroy', $district->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $districts->links() }}
</div>
@endsection
