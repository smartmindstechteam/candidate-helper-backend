@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Operator Details</h1>

    <p><strong>Full Name:</strong> {{ $operator->firstname }} {{ $operator->lastname }}</p>
    <p><strong>Email:</strong> {{ $operator->email ?? 'N/A' }}</p>
    <p><strong>Role:</strong> {{ ucfirst($operator->role) }}</p>
    <p><strong>Status:</strong> {{ ucfirst($operator->status) }}</p>
    <p><strong>Latitude:</strong> {{ $operator->latitude ?? '—' }}</p>
    <p><strong>Longitude:</strong> {{ $operator->longitude ?? '—' }}</p>
    <p><strong>Created By:</strong> {{ $operator->created_by ?? '—' }}</p>

    <a href="{{ route('operators.index') }}" class="btn btn-secondary mt-2">Back</a>
</div>
@endsection
