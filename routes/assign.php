<?php

use App\Http\Controllers\AssignController;

Route::get('/assign/select', [AssignController::class, 'select'])->name('assign.select');
Route::post('/assign/confirm', [AssignController::class, 'confirm'])->name('assign.confirm');
Route::get('/assign', [AssignController::class, 'index'])->name('assign.index');
Route::post('/assign/submit', [AssignController::class, 'store'])->name('assign.store');

Route::get('/students/{id}/assign', [AssignController::class, 'assignPage'])->name('students.assign.page');
Route::post('/students/{id}/assign', [AssignController::class, 'assignPersonal'])->name('students.assign.personal');