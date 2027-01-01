<?php

use App\Http\Controllers\Api\AmanatDownloadController;
use App\Http\Controllers\InvoiceDocumentController;
use App\Http\Controllers\OutreachController;
use Illuminate\Support\Facades\Route;

Route::get('/amanat/version.json', [AmanatDownloadController::class, 'version'])
    ->name('amanat.version');

Route::get('/', function () {
    return view('welcome');
});

/*
| Invoice document routes — admin-only (same session guard as the Filament
| panel). Used by the "Preview" and "Download PDF" actions on invoices.
*/
Route::middleware('auth')->group(function () {
    Route::get('/admin/invoices/{invoice}/preview', [InvoiceDocumentController::class, 'preview'])
        ->name('invoices.preview');

    Route::get('/admin/invoices/{invoice}/pdf', [InvoiceDocumentController::class, 'pdf'])
        ->name('invoices.pdf');

    Route::get('/admin/invoices/{invoice}/download', [InvoiceDocumentController::class, 'download'])
        ->name('invoices.download');
});

/*
| Outreach public endpoints (token-based, no auth): unsubscribe, open
| tracking pixel, proposal click redirect.
*/
Route::get('/outreach/unsubscribe/{token}', [OutreachController::class, 'unsubscribeForm'])
    ->name('outreach.unsubscribe.form');
Route::post('/outreach/unsubscribe/{token}', [OutreachController::class, 'unsubscribe'])
    ->name('outreach.unsubscribe');
Route::get('/outreach/o/{token}', [OutreachController::class, 'open'])->name('outreach.open');
Route::get('/outreach/c/{token}', [OutreachController::class, 'click'])->name('outreach.click');
