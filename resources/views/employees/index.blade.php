<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <h1 class="text-3xl text-sama-teal">Employees</h1>
            <div class="d-flex align-items-center">
                <input type="text" id="employeeSearch" class="form-control me-2" placeholder="Search by name, email, or phone" style="width: 350px;">
                <a href="{{ route('employees.create') }}" class="btn btn-sail">Add Employee</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle" id="employeeTable">
                <thead class="bg-sama-teal text-white">
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Start Date</th>
                        <th>Working Time</th>
                        <th>Days</th>
                        <th>Hours</th>
                        <th>Job Description</th>
                        <th>Contract Info</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td>
                                @if($employee->profile_picture)
                                    <img src="{{ Storage::url($employee->profile_picture) }}" alt="{{ $employee->full_name }}" width="50" height="50" class="rounded-circle">
                                @else
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; color: white;">
                                        {{ substr($employee->full_name, 0, 1) }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $employee->full_name }}</td>
                            <td>{{ $employee->job_email }}</td>
                            <td>{{ $employee->phone_number }}</td>
                            <td>{{ $employee->start_date }}</td>
                            <td class="text-capitalize">{{ str_replace('_', ' ', $employee->working_time) }}</td>
                            <td>
                                @php
                                    $days = json_decode($employee->working_days, true) ?? [];
                                @endphp
                                {{ implode(', ', $days) }}
                            </td>
                            <td>{{ $employee->working_hours_start }} - {{ $employee->working_hours_end }}</td>
                            <td>{{ Str::limit($employee->job_description, 30) }}</td>
                            <td>{{ Str::limit($employee->contract_info, 30) }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-view">View</a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-edit">Edit</a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">No employees found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.getElementById('employeeSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#employeeTable tbody tr');

            rows.forEach(row => {
                const name = row.cells[2].textContent.toLowerCase();
                const email = row.cells[3].textContent.toLowerCase();
                const phone = row.cells[4].textContent.toLowerCase();

                if (name.includes(searchTerm) || email.includes(searchTerm) || phone.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // Show "No employees found" row if no matches
            const noResultsRow = document.querySelector('#employeeTable tbody tr td[colspan="12"]');
            const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
            if (visibleRows.length === 0 && noResultsRow) {
                noResultsRow.parentElement.style.display = '';
            } else if (noResultsRow) {
                noResultsRow.parentElement.style.display = 'none';
            }
        });
    </script>
</x-app-layout>