@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Operators</h1>

    <a href="{{ route('operators.create') }}" class="btn btn-primary mb-3">Add Operator</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($operators as $operator)
            <tr>
                <td>{{ $operator->firstname }} {{ $operator->lastname }}</td>
                <td>{{ $operator->email ?? '—' }}</td>
                <td>{{ ucfirst($operator->role) }}</td>
                <td>
                    <span class="badge 
                        @if($operator->status === 'approved') bg-success 
                        @elseif($operator->status === 'pending') bg-warning 
                        @else bg-danger @endif">
                        {{ ucfirst($operator->status) }}
                    </span>
                </td>
                <td>{{ $operator->latitude ?? '—' }}</td>
                <td>{{ $operator->longitude ?? '—' }}</td>
                <td>
                    <a href="{{ route('operators.show', $operator->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('operators.edit', $operator->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('operators.destroy', $operator->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this operator?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $operators->links() }}
</div>
@endsection
