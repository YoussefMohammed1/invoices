<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerReportsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceAttachmentsController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceDetailsController;
use App\Http\Controllers\InvoiceReportsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\UserController;
use App\Models\invoice_attachments;
use App\Models\invoice_details;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get("invoices/paid_invoices", [InvoiceController::class, "paid_invoices"])->name("invoices.paid_invoices");
Route::get("invoices/unpaid_invoices", [InvoiceController::class, "unpaid_invoices"])->name("invoices.unpaid_invoices");
Route::get("invoices/partial_paid_invoices", [InvoiceController::class, "partial_paid_invoices"])->name("invoices.partial_paid_invoices");
Route::get("invoices/invoices_archieve", [InvoiceController::class, "invoice_archieve"])->name("invoices.invoices_archieve");
Route::get("invoices/restore_invoice/{id}", [InvoiceController::class, "restore_invoice"])->name("invoices.restore_invoice");
Route::get("invoices/show_status/{id}", [InvoiceController::class, "show_status"])->name("invoices.show_status");
Route::get("invoices/update_status/{id}", [InvoiceController::class, "update_status"])->name("invoices.update_status");
Route::get("invoices/print_invoice/{id}", [InvoiceController::class, "print_invoice"])->name("invoices.print_invoice");


Route::resource("/invoices", InvoiceController::class);
Route::get("/invoices/products/{id}", [InvoiceController::class, "getProducts"]);
Route::get("/invoices/invoices_update/{id}", [InvoiceController::class, "invoices_update"])->name("invoices.invoices_update");
Route::get("invoices/force_delete_invoice/{id}", [InvoiceController::class, "force_delete_invoice"])->name("invoices.force_delete_invoice");



Route::resource('/sections', SectionController::class);
Route::resource('/products', ProductController::class);
Route::resource('/invoices_details', InvoiceDetailsController::class);
Route::resource('/invoices_attachments', InvoiceAttachmentsController::class);

Route::get("/invoice_reports", [InvoiceReportsController::class, "index"])->name("invoice_reports");
Route::post("/search_invoices", [InvoiceReportsController::class, "search_invoices"])->name("search_invoices");


Route::get("/customer_reports", [CustomerReportsController::class, "index"])->name("customer_reports");
Route::post("/customer_reports", [CustomerReportsController::class, "customer_reports"])->name("customer_reports");


Route::get('/view_file/{invoice_number}/{file_name}', [InvoiceAttachmentsController::class, 'viewFile']);
Route::get('/download/{invoice_number}/{file_name}', [InvoiceAttachmentsController::class, 'downloadFile']);





Route::group(['middleware' => ['auth']], function() {
    Route::resource('roles','RoleController');
    Route::resource('users','UserController');
});


Route::resource('/users', UserController::class);
Route::get("/users/uptodate/{id}", [UserController::class, "uptodate"])->name("users.uptodate");
Route::resource('/roles', RoleController::class);
Route::get("/roles/uptodate/{id}", [RoleController::class, "uptodate"])->name("roles.uptodate");

Route::get("/read/{id}", [InvoiceController::class, "read"])->name("read");
Route::get("/mark_all_as_read", [InvoiceController::class, "mark_all_as_read"])->name("mark_all_as_read");

Route::get("/AllNotification", [InvoiceController::class, "AllNotification"])->name("AllNotification");







// Route::get('/{page}', [AdminController::class, "index"]);


// Route::middleware(['auth'])->group(function () {
//     Route::get('/{page}', [AdminController::class, "index"]);
// });

