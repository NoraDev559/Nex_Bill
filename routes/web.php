<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\SectionsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InvoicedetailController;
use App\Http\Controllers\InvoiceAchiveController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InvoiceAttachmentsController;
use App\Http\Controllers\Invoices_Report;
use App\Http\Controllers\Customers_Report;
use App\Http\Controllers\Dashboard_Controller;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', [Dashboard_Controller::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::middleware('auth','ckeck.permission')->group(function () {
    Route::resource('invoices', InvoicesController::class);
    Route::resource('sections', SectionsController::class);
    Route::resource('products', ProductController::class);
    Route::resource('Archive', InvoiceAchiveController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('show_users', UserController::class);
    Route::resource('users', UserController::class);
   Route::resource('InvoiceAttachments', InvoiceAttachmentsController::class);

    Route::controller(InvoicesController::class)->group(function () {
        Route::get('/edit_invoice/{id}', 'edit')->name('edit_invoice');
        Route::get('/Status_show/{id}', 'show')->name('Status_show');
        Route::post('/Status_Update/{id}', 'Status_Update')->name('Status_Update');
        Route::get('/Invoice_Paid', 'Invoice_Paid')->name('Invoice_Paid');
        Route::get('/Invoice_UnPaid', 'Invoice_unPaid')->name('Invoice_UnPaid');
        Route::get('/Invoice_Partial', 'Invoice_Partial')->name('Invoice_Partial');
        Route::get('/Print_invoice/{id}', 'Print_invoice')->name('Print_invoice');
        Route::get('/section/{id}', 'getproducts'); 
    });
    Route::controller(InvoicedetailController::class)->group(function () {
        Route::get('/InvoicesDetails/{id}', 'edit')->name('InvoicesDetails.edit');
        Route::post('/delete_file', 'destroy')->name('delete_file');
        Route::get('/download/{invoice_number}/{file_name}', 'get_file')->name('download_file');
        Route::get('/View_file/{invoice_number}/{file_name}', 'open_file')->name('view_file');
    });
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});
Route::group(['middleware' => ['auth']], function() {
Route::get('invoices_report', [Invoices_Report::class, 'index'])->name('invoices_report');
Route::post('Search_invoices', [Invoices_Report::class, 'Search_invoices']);
    Route::get('customers_report', [Customers_Report::class, 'index'])->name("customers_report");
    Route::post('Search_customers', [Customers_Report::class, 'Search_customers'])->name("Search_customers");
    
});

require __DIR__.'/auth.php';