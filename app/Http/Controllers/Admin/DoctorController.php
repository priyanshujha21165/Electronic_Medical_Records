<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    // Display all doctors
    public function index()
    {
        $doctors = Doctor::latest()->paginate(10);
        return view('admin.doctors.index', compact('doctors'));
    }

    // Show form to create doctor
    public function create()
    {
        return view('admin.doctors.create');
    }

    // Store new doctor
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:doctors,email',
            'phone' => 'nullable|string|max:20',
        ]);

        Doctor::create($request->all());

        return redirect()->route('admin.doctors.index')
                         ->with('success', 'Doctor added successfully!');
    }

    // Show edit form
    public function edit(Doctor $doctor)
    {
        return view('admin.doctors.edit', compact('doctor'));
    }

    // Update doctor details
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:doctors,email,' . $doctor->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $doctor->update($request->all());

        return redirect()->route('admin.doctors.index')
                         ->with('success', 'Doctor updated successfully!');
    }

    // Delete doctor
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('admin.doctors.index')
                         ->with('success', 'Doctor removed successfully.');
    }
}
