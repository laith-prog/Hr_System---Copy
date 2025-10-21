<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkLeave extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'employee_id',
        'start_date',
        'end_date',
        'type',
        'reason',
    ];
    
    protected $dates = [
        'start_date',
        'end_date'
    ];
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}