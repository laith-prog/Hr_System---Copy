<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeOvertimes extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'overtime_date',
        'hours',
        'description',
    ];

    protected $casts = [
        'overtime_date' => 'date',
        'hours' => 'decimal:2',
    ];

    /**
     * Relationship: Overtime belongs to an employee.
     */
   // In App\Models\EmployeeOvertimes
public function employee()
{
    return $this->belongsTo(Employee::class, 'employee_id');
}
}
