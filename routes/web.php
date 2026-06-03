<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Pages
Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/programs', [ProgramController::class, 'index'])->name('programs');
Route::get('/programs/{program}', [ProgramController::class, 'show'])->name('programs.show');

Route::get('/contact', [EnquiryController::class, 'create'])->name('contact');
Route::post('/contact', [EnquiryController::class, 'store'])->name('contact.store');

Route::get('/resources', function () {
    return view('pages.resources');
})->name('resources');

// Authentication Routes
// Auth::routes(['register' => false]); // Disable registration for MVP

// Logout route (explicit for clarity)
Route::post('/logout', function() {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Admin Routes (Protected)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Enquiries Management
    Route::get('/enquiries', [AdminController::class, 'enquiries'])->name('enquiries');
    Route::put('/enquiries/{enquiry}/status', [AdminController::class, 'updateEnquiryStatus'])->name('enquiries.update-status');
    Route::delete('/enquiries/{enquiry}', [AdminController::class, 'deleteEnquiry'])->name('enquiries.delete');
    
    // Programs Management
    Route::get('/programs', [AdminController::class, 'programs'])->name('programs');
    Route::get('/programs/create', [AdminController::class, 'createProgram'])->name('programs.create');
    Route::post('/programs', [AdminController::class, 'storeProgram'])->name('programs.store');
    Route::get('/programs/{program}/edit', [AdminController::class, 'editProgram'])->name('programs.edit');
    Route::put('/programs/{program}', [AdminController::class, 'updateProgram'])->name('programs.update');
    Route::delete('/programs/{program}', [AdminController::class, 'deleteProgram'])->name('programs.delete');
});
