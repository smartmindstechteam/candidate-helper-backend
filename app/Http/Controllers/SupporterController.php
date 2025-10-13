<?php

namespace App\Http\Controllers;

use App\Models\Supporter;
use App\Models\SupporterPhone;
use App\Models\SupporterEmergencyContact;
use Illuminate\Http\Request;

class SupporterController extends Controller
{
    public function index()
    {
        $supporters = Supporter::with(['phones', 'emergencyContacts', 'pollingStation', 'district', 'region'])->paginate(10);
        return view('supporters.index', compact('supporters'));
    }

    public function create()
    {
        return view('supporters.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'fourthname' => 'nullable|string|max:255',
            'birthdate' => 'nullable|date',
            'gender' => 'required|in:m,f,other',
            'language' => 'nullable|string|max:255',
            'special_needs' => 'nullable|string',
            'email' => 'nullable|email|unique:supporters,email',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'voter_id' => 'nullable|string',
            'photo_verification' => 'nullable|string',
            'fav_party' => 'nullable|string',
            'status' => 'nullable|in:pending,approved,rejected',
            'pollingstation_id' => 'nullable|exists:polling_stations,id',
            'district_id' => 'nullable|exists:districts,id',
            'region_id' => 'nullable|exists:regions,id',
        ]);

        $supporter = Supporter::create($data);

        // Save phones
        if ($request->phones) {
            foreach ($request->phones as $phone) {
                SupporterPhone::create(['supporter_id' => $supporter->id, 'phone' => $phone]);
            }
        }

        // Save emergency contacts
        if ($request->emergency_contacts) {
            foreach ($request->emergency_contacts as $contact) {
                SupporterEmergencyContact::create([
                    'supporter_id' => $supporter->id,
                    'name' => $contact['name'],
                    'relationship' => $contact['relationship'],
                    'phone' => $contact['phone']
                ]);
            }
        }

        return redirect()->route('supporters.index')->with('success', 'Supporter created successfully');
    }

    public function show(Supporter $supporter)
    {
        $supporter->load(['phones', 'emergencyContacts', 'pollingStation', 'district', 'region']);
        return view('supporters.show', compact('supporter'));
    }

    public function edit(Supporter $supporter)
    {
        $supporter->load(['phones', 'emergencyContacts']);
        return view('supporters.edit', compact('supporter'));
    }

    public function update(Request $request, Supporter $supporter)
    {
        $data = $request->validate([
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'fourthname' => 'nullable|string|max:255',
            'birthdate' => 'nullable|date',
            'gender' => 'required|in:m,f,other',
            'language' => 'nullable|string|max:255',
            'special_needs' => 'nullable|string',
            'email' => 'nullable|email|unique:supporters,email,' . $supporter->id,
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'voter_id' => 'nullable|string',
            'photo_verification' => 'nullable|string',
            'fav_party' => 'nullable|string',
            'status' => 'nullable|in:pending,approved,rejected',
            'pollingstation_id' => 'nullable|exists:polling_stations,id',
            'district_id' => 'nullable|exists:districts,id',
            'region_id' => 'nullable|exists:regions,id',
        ]);

        $supporter->update($data);

        // Update phones
        $supporter->phones()->delete();
        if ($request->phones) {
            foreach ($request->phones as $phone) {
                SupporterPhone::create(['supporter_id' => $supporter->id, 'phone' => $phone]);
            }
        }

        // Update emergency contacts
        $supporter->emergencyContacts()->delete();
        if ($request->emergency_contacts) {
            foreach ($request->emergency_contacts as $contact) {
                SupporterEmergencyContact::create([
                    'supporter_id' => $supporter->id,
                    'name' => $contact['name'],
                    'relationship' => $contact['relationship'],
                    'phone' => $contact['phone']
                ]);
            }
        }

        return redirect()->route('supporters.index')->with('success', 'Supporter updated successfully');
    }

    public function destroy(Supporter $supporter)
    {
        $supporter->delete();
        return redirect()->route('supporters.index')->with('success', 'Supporter deleted successfully');
    }
}
