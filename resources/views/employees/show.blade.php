<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Employee Details') }}
        </h2>
    </x-slot>
    
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1>Employee Details</h1>
            <div>
                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back to List</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    @if($employee->profile_picture)
                        <img src="{{ Storage::url($employee->profile_picture) }}" alt="{{ $employee->full_name }}" class="img-fluid rounded-circle mb-3" style="max-width: 200px; max-height: 200px;">
                    @else
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 200px; height: 200px; color: white; font-size: 72px;">
                            {{ substr($employee->full_name, 0, 1) }}
                        </div>
                    @endif
                    <h3>{{ $employee->full_name }}</h3>
                    <p class="text-muted">{{ $employee->job_description }}</p>
                    <p><strong>Email:</strong> {{ $employee->job_email }}</p>
                </div>
                
                <div class="col-md-8">
                    <h4>Personal Information</h4>
                    <hr>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Birth Date:</strong> {{ $employee->birth_date }}</p>
                            <p><strong>Phone Number:</strong> {{ $employee->phone_number }}</p>
                            <p><strong>Family Status:</strong> {{ ucfirst($employee->family_status) }}</p>
                            <p>
                                <strong>Personal ID Document:</strong> 
                                @if($employee->personal_id_document)
                                    <a href="{{ Storage::url($employee->personal_id_document) }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Address:</strong> {{ $employee->address }}</p>
                            <p><strong>Insurance ID:</strong> {{ $employee->insurance_id ?? 'N/A' }}</p>
                            <p><strong>Bank ID:</strong> {{ $employee->bank_id ?? 'N/A' }}</p>
                        </div>
                    </div>
                    
                    <h4>Employment Information</h4>
                    <hr>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Start Date:</strong> {{ $employee->start_date }}</p>
                            <p><strong>Quit Date:</strong> {{ $employee->quit_date ? $employee->quit_date : 'Still Employed' }}</p>
                            <p><strong>Working Time:</strong> {{ str_replace('_', ' ', ucfirst($employee->working_time)) }}</p>
                            <p><strong>Working Hours:</strong> {{ $employee->working_hours_start }} - {{ $employee->working_hours_end }}</p>
                            <p>
                                <strong>Working Days:</strong>
                                @php
                                    $days = json_decode($employee->working_days);
                                    $formattedDays = collect($days)->map(function($day) {
                                        return ucfirst($day);
                                    })->join(', ');
                                @endphp
                                {{ $formattedDays }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <strong>Contract:</strong> 
                                @if($employee->contract_file)
                                    <a href="{{ Storage::url($employee->contract_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">View File</a>
                                @else
                                    N/A
                                @endif
                            </p>
                            <p><strong>Contract Info:</strong> {{ $employee->contract_info ?? 'N/A' }}</p>
                            <p>
                                <strong>University Certificate:</strong> 
                                @if($employee->university_certificate)
                                    <a href="{{ Storage::url($employee->university_certificate) }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                @else
                                    N/A
                                @endif
                            </p>
                            <p>
                                <strong>Previous Work Certificate:</strong> 
                                @if($employee->previous_work_certificate)
                                    <a href="{{ Storage::url($employee->previous_work_certificate) }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2>Work Leaves</h2>
            <a href="{{ route('work-leaves.create') }}?employee_id={{ $employee->id }}" class="btn btn-primary">Add Leave</a>
        </div>
        <div class="card-body">
            @if(isset($employee->workLeaves) && $employee->workLeaves->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($employee->workLeaves as $leave)
                            <tr>
                                <td>
                                    @php
                                        $leaveTypes = [
                                            'administrative' => 'إجازة إدارية',
                                            'unpaid' => 'إجازة غير مدفوعة',
                                            'sick' => 'إجازة مرضية',
                                            'bereavement' => 'إجازة وفاة',
                                            'hourly' => 'إجازة ساعية',
                                            'work_assignment' => 'إجازة مهمة عمل',
                                        ];
                                        $leaveType = $leaveTypes[$leave->type] ?? ucfirst($leave->type);
                                    @endphp
                                    {{ $leaveType }}
                                </td>
                                <td>{{ $leave->start_date }}</td>
                                <td>{{ $leave->end_date }}</td>
                                <td>
                                    <div class="btn-group">
                                            <a href="{{ route('work-leaves.edit', $leave) }}?from_employee=1" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('work-leaves.destroy', $leave) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this leave?');">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="from_employee" value="1">
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    </table>
                </div>
            @else
                <p class="text-center">No leave records found for this employee.</p>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2>Overtime Records</h2>
            <a href="{{ route('employees.overtimes.create', $employee) }}" class="btn btn-primary">Add Overtime</a>
        </div>
        <div class="card-body">
            @if(isset($employee->overtimes) && $employee->overtimes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Hours</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employee->overtimes as $overtime)
                                <tr>
                                    <td>{{ $overtime->overtime_date->format('Y-m-d') }}</td>
                                    <td>{{ number_format($overtime->hours, 2) }}</td>
                                    <td>{{ $overtime->description }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('employees.overtimes.edit', [$employee, $overtime]) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('employees.overtimes.destroy', [$employee, $overtime]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this overtime record?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center">No overtime records found for this employee.</p>
            @endif
        </div>
    </div>
</x-app-layout>