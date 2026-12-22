<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ExampleImageController;
use App\Http\Controllers\ProductCustomerController;
use App\Http\Controllers\ProductValidationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('guest.form-validation');
// });
Route::middleware('web')->group(function () {
    Route::get('/tes-session', function () {
        return redirect('/hasil')->with('success', 'Session berhasil!');
    });

    Route::get('/hasil', function () {
        return view('hasil');
    });
});


Route::get('/refresh-session', function () {
    session()->keep(['_token']);
    return response()->json(['message' => 'Session refreshed']);
});

// route for config:clear
Route::get('/config-clear', function () {
    Artisan::call('config:clear');
    return 'config:clear';
});

// route for cache:clear
Route::get('/cache-clear', function () {
    Artisan::call('cache:clear');
    return 'cache:clear';
});

// route for view:clear
Route::get('/view-clear', function () {
    Artisan::call('view:clear');
    return 'view:clear';
});

// route for route:clear
Route::get('/route-clear', function () {
    Artisan::call('route:clear');
    return 'route:clear';
});

// route for route:cache
Route::get('/route-cache', function () {
    Artisan::call('route:cache');
    return 'route:cache';
});

// route for storage:link
Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'storage:link';
});

// route for optimize:clear
Route::get('/optimize-clear', function () {
    Artisan::call('optimize:clear');
    return 'optimize:clear done';
});

Route::get('/', [ProductValidationController::class, 'index']);
Route::get('/admin', [AuthController::class, 'login'])->name('login');
Route::post('/auth', [AuthController::class, 'authenticate']);


Route::group(['middleware' => 'auth'], function () {

    Route::get('/logout', [AuthController::class, 'logout']);
    Route::put('/update-profile', [AuthController::class, 'updateProfile']);

    Route::get('/scan', [ScanController::class, 'index']);
    Route::post('/validasi', [ScanController::class, 'validasi'])->name('validasi');

    Route::get('/product', [ProductController::class, 'index']);
    Route::get('/addProduct', [ProductController::class, 'create']);

    // Product
    Route::post('/addProduct', [ProductController::class, 'store'])->name('addProduct');
    Route::put('/updateProduct/{id}', [ProductController::class, 'update'])->name('updateProduct');
    Route::delete('/deleteProduct/{id}', [ProductController::class, 'destroy'])->name('deleteProduct');
    Route::post('/importProduct', [ProductController::class, 'import'])->name('importProduct');
    Route::get('/download-template-product', [ProductController::class, 'downloadTemplate'])->name('product.downloadTemplate');

    // Product Customer
    Route::get('/customerProduct', [ProductCustomerController::class, 'index'])->name('customerProduct');
    Route::get('/customerProductDetail/{id}', [ProductCustomerController::class, 'show']);
    Route::get('/send-pdf-email', [PdfController::class, 'generatePdf']);

    Route::get('/generate-pdf', [PDFController::class, 'generatePDF']);

    Route::get('/send-email-with-attachment/{id}', [MailController::class, 'sendEmailWithAttachment']);
    Route::get('/send-email-link/{id}', [MailController::class, 'sendEmailLink']);
    Route::get('/send-email-false/{id}', [MailController::class, 'sendEmailFalse']);

    Route::put('/updateProductCustomer/{id}', [ProductCustomerController::class, 'update']);

    Route::get('/user', [AuthController::class, 'index']);
    Route::post('/add-user', [AuthController::class, 'addUser']);
    Route::put('/updateUser/{id}', [AuthController::class, 'updateUser']);

    // Example Image
    Route::get('/example-image', [ExampleImageController::class, 'index']);
    Route::put('/updateFoto/{id}', [ExampleImageController::class, 'update']);

});

// Route::get('/send-email', [MailController::class, 'sendEmail']);

// validation
Route::get('/form-validation', [ProductValidationController::class, 'index']);
Route::post('/validation', [ProductValidationController::class, 'cekValidation']);
Route::get('/result-validation/{id}', [ProductValidationController::class, 'result'])->name('result-validation');
Route::get('/result-validation-false/{id}', [ProductValidationController::class, 'resultFalse'])->name('result-validation-false');
Route::get('/certificate/{id}', [ProductValidationController::class, 'getCerificate'])->name('certificate');
Route::get('/certificate2/{id}', [ProductValidationController::class, 'getCerificate2'])->name('certificate2');