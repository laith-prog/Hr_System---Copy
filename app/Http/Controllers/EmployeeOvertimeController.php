<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeOvertimes;
use Illuminate\Http\Request;

class EmployeeOvertimeController extends Controller
{
    /**
     * Display a listing of employee overtimes.
     */
    public function index(Employee $employee)
    {
        $overtimes = $employee->overtimes;
        return view('overtimes.index', compact('overtimes', 'employee'));
    }

    /**
     * Show form to create a new overtime record.
     */
    public function create(Employee $employee)
    {
        return view('overtimes.create', compact('employee'));
    }

    /**
     * Store a newly created overtime record.
     */
    public function store(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'overtime_date' => 'required|date',
            'hours' => 'required|numeric|min:0.01|max:24',
            'description' => 'required|string|max:500',
        ]);

        $validated['employee_id'] = $employee->id;
        
        EmployeeOvertimes::create($validated);

        return redirect()->route('employees.overtimes.index', $employee)
            ->with('success', 'Overtime record created successfully');
    }

    /**
     * Display the specified overtime record.
     */
    public function show(Employee $employee, EmployeeOvertimes $overtime)
    {
        return view('overtimes.show', compact('overtime', 'employee'));
    }

    /**
     * Show form for editing the specified overtime record.
     */
    public function edit(Employee $employee, EmployeeOvertimes $overtime)
    {
        return view('overtimes.edit', compact('overtime', 'employee'));
    }

    /**
     * Update the specified overtime record.
     */
    public function update(Request $request, Employee $employee, EmployeeOvertimes $overtime)
    {
        $validated = $request->validate([
            'overtime_date' => 'required|date',
            'hours' => 'required|numeric|min:0.01|max:24',
            'description' => 'required|string|max:500',
        ]);

        $overtime->update($validated);

        return redirect()->route('employees.overtimes.index', $employee)
            ->with('success', 'Overtime record updated successfully');
    }

    /**
     * Remove the specified overtime record.
     */
    public function destroy(Employee $employee, EmployeeOvertimes $overtime)
    {
        $overtime->delete();

        return redirect()->route('employees.overtimes.index', $employee)
            ->with('success', 'Overtime record deleted successfully');
    }
}