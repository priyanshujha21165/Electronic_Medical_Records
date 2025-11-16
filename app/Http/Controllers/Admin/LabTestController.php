<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;   // ✅ IMPORTANT LINE
use App\Models\LabTest;
use Illuminate\Http\Request;

class LabTestController extends Controller
{
    public function __construct()
    {
        // Only Admin and Super Admin can manage lab tests
        $this->middleware(['auth', 'role:Admin|Super Admin']);
    }

    /**
     * Display a listing of the lab tests.
     */
    public function index()
    {
        $tests = LabTest::orderBy('test_name')->paginate(20);

        // View: resources/views/admin/lab_tests/index.blade.php
        return view('admin.lab_tests.index', compact('tests'));
    }

    /**
     * Show the form for creating a new lab test.
     */
    public function create()
    {
        // View: resources/views/admin/lab_tests/create.blade.php
        return view('admin.lab_tests.create');
    }

    /**
     * Store a newly created lab test in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'test_name' => 'required|string|max:255',
            'test_code' => 'nullable|string|max:50',
            'price'     => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['created_by'] = auth()->id();

        LabTest::create($data);

        return redirect()
            ->route('admin.lab-tests.index')
            ->with('success', 'Lab test created successfully.');
    }

    /**
     * Show the form for editing the specified lab test.
     */
    public function edit(LabTest $labTest)
    {
        // View: resources/views/admin/lab_tests/edit.blade.php
        return view('admin.lab_tests.edit', compact('labTest'));
    }

    /**
     * Update the specified lab test in storage.
     */
    public function update(Request $request, LabTest $labTest)
    {
        $data = $request->validate([
            'test_name' => 'required|string|max:255',
            'test_code' => 'nullable|string|max:50',
            'price'     => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        $labTest->update($data);

        return redirect()
            ->route('admin.lab-tests.index')
            ->with('success', 'Lab test updated successfully.');
    }

    /**
     * Remove the specified lab test from storage.
     */
    public function destroy(LabTest $labTest)
    {
        $labTest->delete();

        return redirect()
            ->route('admin.lab-tests.index')
            ->with('success', 'Lab test deleted.');
    }
}
