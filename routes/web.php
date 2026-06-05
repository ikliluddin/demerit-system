<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OffenseController;
use App\Http\Controllers\ContributeController;
use App\Http\Controllers\ActiveUserController;

Route::get('/', [ActiveUserController::class, 'index'])->name('welcome');
Route::get('/user/stats', [ActiveUserController::class, 'getUserStats'])->name('user.stats');

// Public view student by IC (no login – for student/parent to view only)
Route::post('/view-student', [\App\Http\Controllers\StudentController::class, 'viewByIc'])->name('student.view.by.ic');
Route::get('/view-student/{id}', [\App\Http\Controllers\StudentController::class, 'showPublic'])->name('student.public.view');

Route::get('/offense/add', [OffenseController::class, 'show'])->name('offense.add'); 
Route::get('/contribution/add', [ContributeController::class, 'show'])->name('contribution.add'); 

Route::middleware(['auth', 'verified', AdminMiddleware::class])->group(function () {
    Route::get('/settings', [SystemSettingController::class, 'index'])->name('settings');
}); 

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::delete('/profile/contribution/{id}', [ProfileController::class, 'deleteContribution'])->name('profile.contribution.delete');
    Route::delete('/profile/offense/{id}', [ProfileController::class, 'deleteOffense'])->name('profile.offense.delete');

    // route asing
    require __DIR__.'/dashboard.php';
    require __DIR__.'/user.php';
    require __DIR__.'/offense.php';
    require __DIR__.'/student.php';
    require __DIR__.'/setting.php';
    require __DIR__.'/contribute.php';
    require __DIR__.'/assign.php';
    require __DIR__.'/mail.php';
    require __DIR__.'/api.php';
});

require __DIR__.'/auth.php';