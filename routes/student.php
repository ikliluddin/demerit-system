<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students', [StudentController::class, 'index'])->name('students');
Route::get('/students/ajax', [StudentController::class, 'ajaxList'])->name('students.ajax');
Route::get('/students/ajax-list', [StudentController::class, 'ajaxList'])->name('students.ajax');

Route::get('/students/{id}/assign', [StudentController::class, 'assignPage'])->name('students.assign.page');
Route::post('/students/{id}/assign', [StudentController::class, 'assignPersonal'])->name('students.assign.personal');

Route::get('/students/{id}/{name}', [StudentController::class, 'show'])->name('students.show');

Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');
    Route::delete('/students/{id}/remove', [StudentController::class, 'remove'])->name('students.remove');

    Route::get('/students/group/kohort', [StudentController::class, 'groupByKohort'])->name('students.groupByKohort');

    Route::delete('/students/offense/{id}', [StudentController::class, 'deleteOffense'])->name('students.offense.delete');
    Route::delete('/students/contribution/{id}', [StudentController::class, 'deleteContribution'])->name('students.contribution.delete');
});
