<?php

use Illuminate\Support\Facades\Route;
use App\Filament\Pages\ViewApplicants;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\SecureFileController;

Route::get('/', [LandingPageController::class, 'index'])->name('home');

// Secure file URL – path tidak terlihat di browser (untuk CV, gambar, dokumen)
Route::get('/file/{token}', [SecureFileController::class, 'show'])->name('secure.file');

// Route untuk detail lowongan dan aplikasi
Route::get('/lowongan/{id}', [LandingPageController::class, 'show'])->name('job.detail');
Route::post('/lowongan/{id}/lamar', [LandingPageController::class, 'storeApplication'])->name('job.apply');

Route::middleware(['web'])->group(function () {
    Route::get('/applicants/{jobVacancy}/export/excel', function ($jobVacancy) {
        $page = new ViewApplicants();
        $page->mount($jobVacancy);
        return $page->exportToExcel();
    })->name('applicants.export.excel');

    Route::get('/applicants/{jobVacancy}/export/pdf', function ($jobVacancy) {
        $page = new ViewApplicants();
        $page->mount($jobVacancy);
        return $page->exportToPdf();
    })->name('applicants.export.pdf');
});


