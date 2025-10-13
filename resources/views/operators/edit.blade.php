@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Operator</h1>
    <form action="{{ route('operators.update', $operator->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <label>First Name</label>
                <input type="text" name="firstname" class="form-control" value="{{ old('firstname', $operator->firstname) }}" required>
            </div>
            <div class="col-md-6">
                <label>Last Name</label>
                <input type="text" name="lastname" class="form-control" value="{{ old('lastname', $operator->lastname) }}" required>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $operator->email) }}">
            </div>
            <div class="col-md-6">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="operator" {{ $operator->role == 'operator' ? 'selected' : '' }}>Operator</option>
                    <option value="supervisor" {{ $operator->role == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                    <option value="admin" {{ $operator->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-6">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="pending" {{ $operator->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $operator->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $operator->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Latitude</label>
                <input type="number" step="0.0000001" name="latitude" class="form-control" value="{{ old('latitude', $operator->latitude) }}">
            </div>
            <div class="col-md-3">
                <label>Longitude</label>
                <input type="number" step="0.0000001" name="longitude" class="form-control" value="{{ old('longitude', $operator->longitude) }}">
            </div>
        </div>

        <button class="btn btn-success mt-3">Update</button>
    </form>
</div>
@endsection
