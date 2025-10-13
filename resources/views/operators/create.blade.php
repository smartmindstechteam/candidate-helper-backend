@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Operator</h1>
    <form action="{{ route('operators.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <label>First Name</label>
                <input type="text" name="firstname" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Last Name</label>
                <input type="text" name="lastname" class="form-control" required>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-6">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="operator">Operator</option>
                    <option value="supervisor">Supervisor</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-6">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Latitude</label>
                <input type="number" step="0.0000001" name="latitude" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Longitude</label>
                <input type="number" step="0.0000001" name="longitude" class="form-control">
            </div>
        </div>

        <button class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
