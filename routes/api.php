<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API Routes
Route::prefix('v1')->group(function () {
    // Programs
    Route::get('/programs', [ProgramController::class, 'apiIndex']);
    Route::get('/programs/{program}', [ProgramController::class, 'apiShow']);
    
    // Enquiries
    Route::post('/enquiries', [EnquiryController::class, 'apiStore']);
});

// Protected API Routes (for React admin integration)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Admin Enquiries
    Route::get('/admin/enquiries', [AdminController::class, 'apiEnquiries']);
    Route::put('/admin/enquiries/{enquiry}/status', [AdminController::class, 'apiUpdateEnquiryStatus']);
    Route::delete('/admin/enquiries/{enquiry}', [AdminController::class, 'apiDeleteEnquiry']);
});
