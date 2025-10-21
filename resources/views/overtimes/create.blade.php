<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Overtime for') }} {{ $employee->full_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

                <h3 class="mb-4">New Overtime Record</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('employees.overtimes.store', $employee) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="overtime_date" class="form-label">Overtime Date</label>
                        <input type="date" name="overtime_date" id="overtime_date" class="form-control" value="{{ old('overtime_date') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="hours" class="form-label">Hours</label>
                        <input type="number" name="hours" id="hours" step="0.01" min="0.01" max="24" class="form-control" value="{{ old('hours') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="3" class="form-control" maxlength="500" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('employees.overtimes.index', $employee) }}" class="btn btn-secondary">Back</a>
                        <button type="submit" class="btn btn-primary">Save Overtime</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
