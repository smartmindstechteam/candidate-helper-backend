@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Supporters</h1>
    <a href="{{ route('supporters.create') }}" class="btn btn-primary mb-3">Add Supporter</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($supporters as $supporter)
            <tr>
                <td>{{ $supporter->firstname }} {{ $supporter->lastname }}</td>
                <td>{{ $supporter->email }}</td>
                <td>{{ $supporter->status }}</td>
                <td>
                    <a href="{{ route('supporters.show', $supporter->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('supporters.edit', $supporter->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('supporters.destroy', $supporter->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $supporters->links() }}
</div>
@endsection
