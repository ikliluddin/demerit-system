<?php
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/students', [StudentController::class, 'index'])->name('students');
Route::get('/students/ajax', [StudentController::class, 'ajaxList'])->name('students.ajax');
Route::get('/students/ajax-list', [StudentController::class, 'ajaxList'])->name('students.ajax');
Route::get('/students/{id}/{name}', [StudentController::class, 'show'])->name('students.show');

Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');
    Route::delete('/students/{id}/remove', [StudentController::class, 'remove'])->name('students.remove');
    Route::get('/students/group/kohort', [StudentController::class, 'groupByKohort'])->name('students.groupByKohort');
});