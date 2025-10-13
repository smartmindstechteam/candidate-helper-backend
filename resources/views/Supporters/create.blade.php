@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Supporter</h1>
    <form action="{{ route('supporters.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="firstname" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Middle Name</label>
            <input type="text" name="middlename" class="form-control">
        </div>
        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lastname" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="m">Male</option>
                <option value="f">Female</option>
                <option value="other">Other</option>
            </select>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
        <!-- Add more fields as needed (phones, emergency contacts, address, etc.) -->
        <button class="btn btn-success mt-2">Save</button>
    </form>
</div>
@endsection
