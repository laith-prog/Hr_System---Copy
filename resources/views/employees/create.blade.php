<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="card">
        <div class="card-header">
            <h1>Add New Employee</h1>
        </div>
        <div class="card-body">
            <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name') }}" required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="job_email" class="form-label">Job Email *</label>
                            <input type="email" class="form-control @error('job_email') is-invalid @enderror" id="job_email" name="job_email" value="{{ old('job_email') }}" required>
                            @error('job_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="profile_picture" class="form-label">Profile Picture</label>
                            <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" id="profile_picture" name="profile_picture">
                            @error('profile_picture')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="personal_id_document" class="form-label">Personal ID Document</label>
                            <input type="file" class="form-control @error('personal_id_document') is-invalid @enderror" id="personal_id_document" name="personal_id_document">
                            @error('personal_id_document')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="birth_date" class="form-label">Birth Date *</label>
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required>
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date *</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="quit_date" class="form-label">Quit Date</label>
                            <input type="date" class="form-control @error('quit_date') is-invalid @enderror" id="quit_date" name="quit_date" value="{{ old('quit_date') }}">
                            @error('quit_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="contract_file" class="form-label">Contract File (PDF/Image)</label>
                            <input type="file" class="form-control @error('contract_file') is-invalid @enderror" id="contract_file" name="contract_file">
                            @error('contract_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="contract_info" class="form-label">Contract Information</label>
                            <textarea class="form-control @error('contract_info') is-invalid @enderror" id="contract_info" name="contract_info" rows="2">{{ old('contract_info') }}</textarea>
                            @error('contract_info')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="university_certificate" class="form-label">University Certificate</label>
                            <input type="file" class="form-control @error('university_certificate') is-invalid @enderror" id="university_certificate" name="university_certificate">
                            @error('university_certificate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="previous_work_certificate" class="form-label">Previous Work Certificate</label>
                            <input type="file" class="form-control @error('previous_work_certificate') is-invalid @enderror" id="previous_work_certificate" name="previous_work_certificate">
                            @error('previous_work_certificate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Phone Number *</label>
                            <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required>
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="family_status" class="form-label">Family Status *</label>
                            <select class="form-select @error('family_status') is-invalid @enderror" id="family_status" name="family_status" required>
                                <option value="">Select Status</option>
                                <option value="single" {{ old('family_status') == 'single' ? 'selected' : '' }}>Single</option>
                                <option value="married" {{ old('family_status') == 'married' ? 'selected' : '' }}>Married</option>
                                <option value="divorced" {{ old('family_status') == 'divorced' ? 'selected' : '' }}>Divorced</option>
                                <option value="widowed" {{ old('family_status') == 'widowed' ? 'selected' : '' }}>Widowed</option>
                            </select>
                            @error('family_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="address" class="form-label">Address *</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="insurance_id" class="form-label">Insurance ID</label>
                            <input type="text" class="form-control @error('insurance_id') is-invalid @enderror" id="insurance_id" name="insurance_id" value="{{ old('insurance_id') }}">
                            @error('insurance_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="bank_id" class="form-label">Bank ID</label>
                            <input type="text" class="form-control @error('bank_id') is-invalid @enderror" id="bank_id" name="bank_id" value="{{ old('bank_id') }}">
                            @error('bank_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="job_description" class="form-label">Job Description *</label>
                    <textarea class="form-control @error('job_description') is-invalid @enderror" id="job_description" name="job_description" rows="3" required>{{ old('job_description') }}</textarea>
                    @error('job_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="working_time" class="form-label">Working Time *</label>
                            <select class="form-select @error('working_time') is-invalid @enderror" id="working_time" name="working_time" required>
                                <option value="">Select Type</option>
                                <option value="full_time" {{ old('working_time') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                                <option value="part_time" {{ old('working_time') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                            </select>
                            @error('working_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="working_hours_start" class="form-label">Working Hours Start *</label>
                            <input type="time" class="form-control @error('working_hours_start') is-invalid @enderror" id="working_hours_start" name="working_hours_start" value="{{ old('working_hours_start') }}" required>
                            @error('working_hours_start')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="working_hours_end" class="form-label">Working Hours End *</label>
                            <input type="time" class="form-control @error('working_hours_end') is-invalid @enderror" id="working_hours_end" name="working_hours_end" value="{{ old('working_hours_end') }}" required>
                            @error('working_hours_end')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Working Days *</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="working_days[]" value="monday" id="monday" {{ (is_array(old('working_days')) && in_array('monday', old('working_days'))) ? 'checked' : '' }}>
                            <label class="form-check-label" for="monday">Monday</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="working_days[]" value="tuesday" id="tuesday" {{ (is_array(old('working_days')) && in_array('tuesday', old('working_days'))) ? 'checked' : '' }}>
                            <label class="form-check-label" for="tuesday">Tuesday</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="working_days[]" value="wednesday" id="wednesday" {{ (is_array(old('working_days')) && in_array('wednesday', old('working_days'))) ? 'checked' : '' }}>
                            <label class="form-check-label" for="wednesday">Wednesday</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="working_days[]" value="thursday" id="thursday" {{ (is_array(old('working_days')) && in_array('thursday', old('working_days'))) ? 'checked' : '' }}>
                            <label class="form-check-label" for="thursday">Thursday</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="working_days[]" value="friday" id="friday" {{ (is_array(old('working_days')) && in_array('friday', old('working_days'))) ? 'checked' : '' }}>
                            <label class="form-check-label" for="friday">Friday</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="working_days[]" value="saturday" id="saturday" {{ (is_array(old('working_days')) && in_array('saturday', old('working_days'))) ? 'checked' : '' }}>
                            <label class="form-check-label" for="saturday">Saturday</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="working_days[]" value="sunday" id="sunday" {{ (is_array(old('working_days')) && in_array('sunday', old('working_days'))) ? 'checked' : '' }}>
                            <label class="form-check-label" for="sunday">Sunday</label>
                        </div>
                    </div>
                    @error('working_days')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Employee</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>