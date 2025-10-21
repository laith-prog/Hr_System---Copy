<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'job_email',
        'profile_picture',
        'personal_id_document',
        'birth_date',
        'start_date',
        'quit_date',
        'contract_file',
        'contract_info',
        'university_certificate',
        'previous_work_certificate',
        'phone_number',
        'address',
        'family_status',
        'insurance_id',
        'bank_id',
        'job_description',
        'working_time',
        'working_days',
        'working_hours_start',
        'working_hours_end',
    ];

    protected $dates = [
        'birth_date' => 'date',
        'start_date' => 'date',
        'quit_date' => 'date',
        'working_days' => 'array',
        'working_hours_start' => 'datetime:H:i',
        'working_hours_end' => 'datetime:H:i',
    ];
    public function workLeaves()
    {
        return $this->hasMany(WorkLeave::class);
    }
    // In App\Models\Employee
public function overtimes()
{
    return $this->hasMany(EmployeeOvertimes::class, 'employee_id');
}

}
