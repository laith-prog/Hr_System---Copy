<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Work Leaves</h1>
        <a href="{{ route('work-leaves.create') }}" class="btn btn-primary">Add Work Leave</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee</th>
                    <th>Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($workLeaves as $leave)
                    <tr>
                        <td>{{ $leave->id }}</td>
                        <td>
                            <a href="{{ route('employees.show', $leave->employee) }}">
                                {{ $leave->employee->full_name }}
                            </a>
                        </td>
                        <td>{{ ucfirst($leave->type) }}</td>
                        <td>{{ $leave->start_date }}</td>
                        <td>{{ $leave->end_date }}</td>
                        
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('work-leaves.show', $leave) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('work-leaves.edit', $leave) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('work-leaves.destroy', $leave) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this leave?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No work leaves found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
