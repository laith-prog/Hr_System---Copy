<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="card">
        <div class="card-header">
            <h1>Edit Work Leave</h1>
        </div>
        <div class="card-body">
            <form action="{{ route('work-leaves.update', $workLeave) }}" method="POST">
                @csrf
                @method('PUT')
                
                @if(request()->has('from_employee'))
                    <input type="hidden" name="redirect_to_employee" value="1">
                @endif
                
                <div class="mb-3">
                    <label for="employee_id" class="form-label">Employee *</label>
                    <select class="form-select @error('employee_id') is-invalid @enderror" id="employee_id" disabled required>
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $workLeave->employee_id) == $employee->id ? 'selected' : '' }}>
                                {{ $employee->full_name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="employee_id" value="{{ $workLeave->employee_id }}">
                    @error('employee_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date *</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', $workLeave->start_date) }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="end_date" class="form-label">End Date *</label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date', $workLeave->end_date) }}" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="type" class="form-label">Leave Type *</label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="administrative" {{ old('type', $workLeave->type) == 'administrative' ? 'selected' : '' }}>إجازة إدارية</option>
                                <option value="unpaid" {{ old('type', $workLeave->type) == 'unpaid' ? 'selected' : '' }}>إجازة غير مدفوعة</option>
                                <option value="sick" {{ old('type', $workLeave->type) == 'sick' ? 'selected' : '' }}>إجازة مرضية</option>
                                <option value="bereavement" {{ old('type', $workLeave->type) == 'bereavement' ? 'selected' : '' }}>إجازة وفاة</option>
                                <option value="hourly" {{ old('type', $workLeave->type) == 'hourly' ? 'selected' : '' }}>إجازة ساعية</option>
                                <option value="work_assignment" {{ old('type', $workLeave->type) == 'work_assignment' ? 'selected' : '' }}>إجازة مهمة عمل</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="pending" {{ old('status', $workLeave->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $workLeave->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status', $workLeave->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="reason" class="form-label">Reason</label>
                    <textarea class="form-control @error('reason') is-invalid @enderror" id="reason" name="reason" rows="3">{{ old('reason', $workLeave->reason) }}</textarea>
                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-flex justify-content-between">
                    @if(request()->has('from_employee'))
                        <a href="{{ route('employees.show', $workLeave->employee_id) }}" class="btn btn-secondary">Cancel</a>
                    @else
                        <a href="{{ route('work-leaves.index') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                    <button type="submit" class="btn btn-primary">Update Work Leave</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>