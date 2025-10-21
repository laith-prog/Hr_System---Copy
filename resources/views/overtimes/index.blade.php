<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Overtime Records for') }} {{ $employee->full_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1>Overtime Records</h1>
                        <div>
                            <a href="{{ route('employees.index') }}" class="btn btn-secondary me-2">Back to Employees</a>
                            <a href="{{ route('employees.overtimes.create', $employee) }}" class="btn btn-primary">Add Overtime</a>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Hours</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($overtimes as $overtime)
                                    <tr>
                                        <td>{{ $overtime->id }}</td>
                                        <td>{{ $overtime->overtime_date }}</td>
                                        <td>{{ $overtime->hours }}</td>
                                        <td>{{ Str::limit($overtime->description, 30) }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('employees.overtimes.show', [$employee, $overtime]) }}" class="btn btn-sm btn-info">View</a>
                                                <a href="{{ route('employees.overtimes.edit', [$employee, $overtime]) }}" class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('employees.overtimes.destroy', [$employee, $overtime]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this overtime record?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No overtime records found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>