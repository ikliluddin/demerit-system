<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students', [StudentController::class, 'index'])->name('students');
Route::get('/students/ajax', [StudentController::class, 'index'])->name('students.ajax');
Route::get('/students/ajax-list', [StudentController::class, 'index'])->name('students.ajax');


Route::get('/students/{id}/assign', [StudentController::class, 'assignPage'])->name('students.assign.page');

Route::get('/students/{id}/{name}', [StudentController::class, 'show'])->name('students.show');
Route::get('/students/{id}/{name}/pdf', [StudentController::class, 'exportPdf'])->name('students.pdf');

Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');
    Route::delete('/students/{id}/remove', [StudentController::class, 'remove'])->name('students.remove');
    Route::post('/students/remove-multiple', [StudentController::class, 'removeMultiple'])->name('students.remove.multiple');

    Route::get('/students/group/kohort', [StudentController::class, 'groupByKohort'])->name('students.groupByKohort');

    Route::delete('/students/offense/{id}', [StudentController::class, 'deleteOffense'])->name('students.offense.delete');
    Route::delete('/students/contribution/{id}', [StudentController::class, 'deleteContribution'])->name('students.contribution.delete');
    Route::post('/students/offense/{id}/restore', [StudentController::class, 'restoreOffense'])->name('students.offense.restore');
    Route::post('/students/contribution/{id}/restore', [StudentController::class, 'restoreContribution'])->name('students.contribution.restore');
});
