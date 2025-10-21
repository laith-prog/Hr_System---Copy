<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1>Work Leave Details</h1>
            <div class="btn-group">
                <a href="{{ route('work-leaves.edit', $workLeave) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('work-leaves.destroy', $workLeave) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this leave?')">Delete</button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Employee Information</h5>
                    <p><strong>Name:</strong> <a href="{{ route('employees.show', $workLeave->employee) }}">{{ $workLeave->employee->full_name }}</a></p>
                </div>
                <div class="col-md-6">
                    <h5>Leave Status</h5>
                    <p>
                        <span class="badge bg-{{ $workLeave->status == 'approved' ? 'success' : ($workLeave->status == 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($workLeave->status) }}
                        </span>
                    </p>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Leave Period</h5>
                    <p><strong>Start Date:</strong> {{ $workLeave->start_date }}</p>
                    <p><strong>End Date:</strong> {{ $workLeave->end_date }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Leave Details</h5>
                    <p><strong>Type:</strong> {{ ucfirst($workLeave->type) }}</p>
                </div>
            </div>
            
            <div class="mb-4">
                <h5>Reason</h5>
                <p>{{ $workLeave->reason ?? 'No reason provided' }}</p>
            </div>
            
            <a href="{{ route('work-leaves.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</x-app-layout>