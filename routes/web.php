<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');






})->middleware(['auth', 'verified'])->name('dashboard');

    Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/attendance', [AttendanceController::class, 'timeInOut'])->name('attendance');
    Route::get('/my-records', [AttendanceController::class, 'myRecords'])
    ->middleware(['auth'])
    ->name('records');

    Route::get('/export-dtr', [AttendanceController::class, 'export'])->name('export.dtr');
    Route::post('/continue-work', [AttendanceController::class, 'continueWork'])->name('continue.work');
    Route::get('/dashboard', [AttendanceController::class, 'dashboard'])
    ->middleware(['auth'])
    ->name('dashboard');

    Route::get('/admin/pending-users', [App\Http\Controllers\AdminController::class, 'pendingUsers'])
    ->name('admin.pending');
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])
    ->name('admin.dashboard');
    Route::get('/admin/activity-feed', [App\Http\Controllers\AdminController::class, 'activityFeed']);

    Route::post('/admin/approve/{id}', [AdminController::class, 'approve'])
    ->name('admin.approve');
    Route::post('/admin/approve/{id}', [AdminController::class, 'approve'])
    ->name('admin.approve');



    //manage employees
    Route::get('/admin/employees', [App\Http\Controllers\AdminController::class, 'employees'])
    ->name('admin.employees');

    Route::get('/admin/employees/{id}', [App\Http\Controllers\AdminController::class, 'employeeProfile'])
    ->name('admin.employee.profile');


});

require __DIR__.'/auth.php';
