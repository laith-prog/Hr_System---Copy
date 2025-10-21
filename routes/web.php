<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\WorkLeaveController;
use App\Http\Controllers\EmployeeOvertimeController;

// Route::get('/', function () {
//     return view('welcome');
// });





Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   
    
    Route::get('/', function () {
    return redirect()->route('employees.index');
});
    Route::resource('employees', EmployeeController::class);
    Route::resource('employees.overtimes', EmployeeOvertimeController::class);

Route::resource('work-leaves', WorkLeaveController::class)->parameters([
    'work-leaves' => 'work_leave',
]);});

require __DIR__.'/auth.php';
