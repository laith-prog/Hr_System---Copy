<?php

namespace App\Http\Controllers;

use App\Models\WorkLeave;
use App\Models\Employee;
use Illuminate\Http\Request;

class WorkLeaveController extends Controller
{
    public function index()
    {
        $workLeaves = WorkLeave::with('employee')->get();
        return view('work_leaves.index', compact('workLeaves'));
    }

    public function create(Request $request)
    {
        $employees = Employee::all();
        $selectedEmployeeId = $request->query('employee_id');
        return view('work_leaves.create', compact('employees', 'selectedEmployeeId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
'type' => 'required|in:administrative,unpaid,sick,bereavement,hourly,work_assignment',
            'reason' => 'nullable|string',
        ]);
        
        WorkLeave::create($validated);
        
        // Redirect back to the employee's show page if coming from there
        if ($request->has('employee_id')) {
            return redirect()->route('employees.show', $request->employee_id)->with('success', 'Work leave created successfully');
        }
        
        return redirect()->route('work-leaves.index')->with('success', 'Work leave created successfully');
    }

    public function show(WorkLeave $workLeave)
    {
        return view('work_leaves.show', compact('workLeave'));
    }

    public function edit(WorkLeave $workLeave)
    {
        $employees = Employee::all();
        return view('work_leaves.edit', compact('workLeave', 'employees'));
    }

    public function update(Request $request, WorkLeave $workLeave)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
'type' => 'required|in:administrative,unpaid,sick,bereavement,hourly,work_assignment',
            'reason' => 'nullable|string',
        ]);
        
        $workLeave->update($validated);
        
        // Redirect back to the employee's show page if the employee_id was provided
        if ($request->has('redirect_to_employee') && $request->redirect_to_employee) {
            return redirect()->route('employees.show', $workLeave->employee_id)->with('success', 'Work leave updated successfully');
        }
        
        return redirect()->route('work-leaves.index')->with('success', 'Work leave updated successfully');
    }

    public function destroy(WorkLeave $workLeave)
    {
        $employeeId = $workLeave->employee_id;
        $workLeave->delete();
        
        // Check if the request comes with a referrer from employee show page
        if (request()->has('from_employee') && request()->from_employee) {
            return redirect()->route('employees.show', $employeeId)->with('success', 'Work leave deleted successfully');
        }
        
        return redirect()->route('work-leaves.index')->with('success', 'Work leave deleted successfully');
    }
}