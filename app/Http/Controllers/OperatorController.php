<?php

namespace App\Http\Controllers;

use App\Models\Operator;
use App\Models\OperatorPhone;
use App\Models\OperatorEmergencyContact;
use Illuminate\Http\Request;

class OperatorController extends Controller
{
    public function index()
    {
        $operators = Operator::with(['phones', 'emergencyContacts', 'tasks', 'supporters', 'events'])->paginate(10);
        return view('operators.index', compact('operators'));
    }

    public function create()
    {
        return view('operators.create');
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
            'email' => 'nullable|email|unique:operators,email',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'role' => 'required|in:operator,supervisor,admin',
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        $operator = Operator::create($data);

        if ($request->phones) {
            foreach ($request->phones as $phone) {
                OperatorPhone::create(['operator_id' => $operator->id, 'phone' => $phone]);
            }
        }

        if ($request->emergency_contacts) {
            foreach ($request->emergency_contacts as $contact) {
                OperatorEmergencyContact::create([
                    'operator_id' => $operator->id,
                    'name' => $contact['name'],
                    'relationship' => $contact['relationship'],
                    'phone' => $contact['phone']
                ]);
            }
        }

        return redirect()->route('operators.index')->with('success', 'Operator created successfully');
    }

    public function show(Operator $operator)
    {
        $operator->load(['phones', 'emergencyContacts', 'tasks', 'supporters', 'events']);
        return view('operators.show', compact('operator'));
    }

    public function edit(Operator $operator)
    {
        $operator->load(['phones', 'emergencyContacts']);
        return view('operators.edit', compact('operator'));
    }

    public function update(Request $request, Operator $operator)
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
            'email' => 'nullable|email|unique:operators,email,' . $operator->id,
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'role' => 'required|in:operator,supervisor,admin',
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        $operator->update($data);

        $operator->phones()->delete();
        if ($request->phones) {
            foreach ($request->phones as $phone) {
                OperatorPhone::create(['operator_id' => $operator->id, 'phone' => $phone]);
            }
        }

        $operator->emergencyContacts()->delete();
        if ($request->emergency_contacts) {
            foreach ($request->emergency_contacts as $contact) {
                OperatorEmergencyContact::create([
                    'operator_id' => $operator->id,
                    'name' => $contact['name'],
                    'relationship' => $contact['relationship'],
                    'phone' => $contact['phone']
                ]);
            }
        }

        return redirect()->route('operators.index')->with('success', 'Operator updated successfully');
    }

    public function destroy(Operator $operator)
    {
        $operator->delete();
        return redirect()->route('operators.index')->with('success', 'Operator deleted successfully');
    }
}
