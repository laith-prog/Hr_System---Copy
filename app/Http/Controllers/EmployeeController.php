<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'job_email' => 'required|email|unique:employees,job_email',
            'profile_picture' => 'nullable|image|max:2048',
            'personal_id_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'birth_date' => 'required|date',
            'start_date' => 'required|date',
            'quit_date' => 'nullable|date',
            'contract_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'contract_info' => 'nullable|string',
            'university_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'previous_work_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string',
            'family_status' => 'required|in:single,married,divorced,widowed',
            'insurance_id' => 'nullable|string|max:255',
            'bank_id' => 'nullable|string|max:255',
            'job_description' => 'required|string',
            'working_time' => 'required|in:full_time,part_time',
            'working_days' => 'required|array',
            'working_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'working_hours_start' => 'required|date_format:H:i',
            'working_hours_end' => 'required|date_format:H:i',
        ]);

        // Handle file uploads
        if ($request->hasFile('profile_picture')) {
            $validated['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        if ($request->hasFile('personal_id_document')) {
            $validated['personal_id_document'] = $request->file('personal_id_document')->store('personal_ids', 'public');
        }

        if ($request->hasFile('contract_file')) {
            $validated['contract_file'] = $request->file('contract_file')->store('contracts', 'public');
        }

        if ($request->hasFile('university_certificate')) {
            $validated['university_certificate'] = $request->file('university_certificate')->store('certificates', 'public');
        }

        if ($request->hasFile('previous_work_certificate')) {
            $validated['previous_work_certificate'] = $request->file('previous_work_certificate')->store('certificates', 'public');
        }

        $validated['working_days'] = json_encode($validated['working_days']);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully');
    }

    public function show(Employee $employee)
    {
        
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'job_email' => 'required|email|unique:employees,job_email,' . $employee->id,
            'profile_picture' => 'nullable|image|max:2048',
            'personal_id_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'birth_date' => 'required|date',
            'start_date' => 'required|date',
            'quit_date' => 'nullable|date',
            'contract_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'contract_info' => 'nullable|string',
            'university_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'previous_work_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string',
            'family_status' => 'required|in:single,married,divorced,widowed',
            'insurance_id' => 'nullable|string|max:255',
            'bank_id' => 'nullable|string|max:255',
            'job_description' => 'required|string',
            'working_time' => 'required|in:full_time,part_time',
            'working_days' => 'required|array',
            'working_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'working_hours_start' => 'required',
            'working_hours_end' => 'required',
        ]);

        // File uploads with cleanup
         if ($request->hasFile('profile_picture')) {
        if ($employee->profile_picture) {
            Storage::disk('public')->delete($employee->profile_picture);
        }
        $validated['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
    }

    if ($request->hasFile('personal_id_document')) {
        if ($employee->personal_id_document) {
            Storage::disk('public')->delete($employee->personal_id_document);
        }
        $validated['personal_id_document'] = $request->file('personal_id_document')->store('personal_ids', 'public');
    }

    if ($request->hasFile('contract_file')) {
        if ($employee->contract_file) {
            Storage::disk('public')->delete($employee->contract_file);
        }
        $validated['contract_file'] = $request->file('contract_file')->store('contracts', 'public');
    }

    if ($request->hasFile('university_certificate')) {
        if ($employee->university_certificate) {
            Storage::disk('public')->delete($employee->university_certificate);
        }
        $validated['university_certificate'] = $request->file('university_certificate')->store('certificates', 'public');
    }

    if ($request->hasFile('previous_work_certificate')) {
        if ($employee->previous_work_certificate) {
            Storage::disk('public')->delete($employee->previous_work_certificate);
        }
        $validated['previous_work_certificate'] = $request->file('previous_work_certificate')->store('certificates', 'public');
    }

    $validated['working_days'] = json_encode($validated['working_days']);

    $employee->update($validated);

    return redirect()->route('employees.index')->with('success', 'Employee updated successfully');}

    public function destroy(Employee $employee)
    {
        // Delete uploaded files
        $files = [
            'profile_picture',
            'personal_id_document',
            'contract_file',
            'university_certificate',
            'previous_work_certificate',
        ];

        foreach ($files as $file) {
            if ($employee->$file) {
                Storage::disk('public')->delete($employee->$file);
            }
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully');
    }
}
