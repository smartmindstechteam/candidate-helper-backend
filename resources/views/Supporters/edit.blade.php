@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Supporter</h1>
    <form action="{{ route('supporters.update', $supporter->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="firstname" class="form-control" value="{{ old('firstname', $supporter->firstname) }}" required>
        </div>

        <div class="form-group">
            <label>Middle Name</label>
            <input type="text" name="middlename" class="form-control" value="{{ old('middlename', $supporter->middlename) }}">
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lastname" class="form-control" value="{{ old('lastname', $supporter->lastname) }}" required>
        </div>

        <div class="form-group">
            <label>Fourth Name</label>
            <input type="text" name="fourthname" class="form-control" value="{{ old('fourthname', $supporter->fourthname) }}">
        </div>

        <div class="form-group">
            <label>Birthdate</label>
            <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate', $supporter->birthdate) }}">
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="m" {{ old('gender', $supporter->gender) == 'm' ? 'selected' : '' }}>Male</option>
                <option value="f" {{ old('gender', $supporter->gender) == 'f' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender', $supporter->gender) == 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $supporter->email) }}">
        </div>

        <div class="form-group">
            <label>Language</label>
            <input type="text" name="language" class="form-control" value="{{ old('language', $supporter->language) }}">
        </div>

        <div class="form-group">
            <label>Special Needs</label>
            <textarea name="special_needs" class="form-control">{{ old('special_needs', $supporter->special_needs) }}</textarea>
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control">{{ old('address', $supporter->address) }}</textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending" {{ old('status', $supporter->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ old('status', $supporter->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ old('status', $supporter->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <!-- Add phones -->
        <div class="form-group">
            <label>Phones</label>
            @foreach($supporter->phones as $index => $phone)
                <input type="text" name="phones[]" class="form-control mb-1" value="{{ old('phones.' . $index, $phone->phone) }}">
            @endforeach
            <input type="text" name="phones[]" class="form-control mb-1" placeholder="Add new phone">
        </div>

        <!-- Add emergency contacts -->
        <div class="form-group">
            <label>Emergency Contacts</label>
            @foreach($supporter->emergencyContacts as $index => $contact)
                <input type="text" name="emergency_contacts[{{ $index }}][name]" class="form-control mb-1" value="{{ old('emergency_contacts.' . $index . '.name', $contact->name) }}" placeholder="Name">
                <input type="text" name="emergency_contacts[{{ $index }}][relationship]" class="form-control mb-1" value="{{ old('emergency_contacts.' . $index . '.relationship', $contact->relationship) }}" placeholder="Relationship">
                <input type="text" name="emergency_contacts[{{ $index }}][phone]" class="form-control mb-1" value="{{ old('emergency_contacts.' . $index . '.phone', $contact->phone) }}" placeholder="Phone">
            @endforeach
            <input type="text" name="emergency_contacts[new][name]" class="form-control mb-1" placeholder="Add new contact name">
            <input type="text" name="emergency_contacts[new][relationship]" class="form-control mb-1" placeholder="Relationship">
            <input type="text" name="emergency_contacts[new][phone]" class="form-control mb-1" placeholder="Phone">
        </div>

        <button class="btn btn-success mt-2">Update</button>
    </form>
</div>
@endsection
