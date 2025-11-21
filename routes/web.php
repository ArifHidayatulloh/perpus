<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Kiosk\BookController as KioskBookController;
use App\Http\Controllers\Kiosk\GuestBookController;
use App\Http\Controllers\Kiosk\LoanController as KioskLoanController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\LoanReturnController as AdminLoanReturnController;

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

Route::get('/', function () {
    return view('kiosk.home');
})->name('kiosk.home');

// Kiosk routes (public)
Route::prefix('/')->name('kiosk.')->group(function () {
    Route::get('books', [KioskBookController::class, 'index'])->name('books.index');
    Route::get('guest-book/create', [GuestBookController::class, 'create'])->name('guest-book.create');
    Route::post('guest-book', [GuestBookController::class, 'store'])->name('guest-book.store');

    Route::get('loans/create', [KioskLoanController::class, 'create'])->name('loans.create');
    Route::post('loans', [KioskLoanController::class, 'store'])->name('loans.store');
    Route::get('loans/{loan}/receipt', [KioskLoanController::class, 'receipt'])->name('loans.receipt');
});

// Admin auth routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('/books', AdminBookController::class, ['as' => 'admin']);
        Route::get('/loans', [AdminLoanReturnController::class, 'index'])->name('loans.index');
        Route::get('/loans/{loan}', [AdminLoanReturnController::class, 'show'])->name('loans.show');
        Route::post('/loans/{loan}/return', [AdminLoanReturnController::class, 'processReturn'])->name('loans.processReturn');
        Route::get('/loans/{loan}/receipt', [AdminLoanReturnController::class, 'receipt'])->name('loans.receipt');

        // Fines management
        Route::get('/fines', [\App\Http\Controllers\Admin\FineController::class, 'index'])->name('fines.index');
        Route::get('/fines/{fine}', [\App\Http\Controllers\Admin\FineController::class, 'show'])->name('fines.show');
        Route::post('/fines/{fine}/pay', [\App\Http\Controllers\Admin\FineController::class, 'pay'])->name('fines.pay');

        // Reports
        Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/loans/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportLoansPdf'])->name('reports.loans.pdf');
        Route::get('/reports/loans/excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportLoansExcel'])->name('reports.loans.excel');
        Route::get('/reports/guest-book', [\App\Http\Controllers\Admin\ReportController::class, 'guestBookIndex'])->name('reports.guest-book');
        Route::get('/reports/guest-book/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportGuestBookPdf'])->name('reports.guest-book.pdf');
        Route::get('/reports/guest-book/excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportGuestBookExcel'])->name('reports.guest-book.excel');
        Route::get('/reports/guest-book/csv', [\App\Http\Controllers\Admin\ReportController::class, 'exportGuestBookCsv'])->name('reports.guest-book.csv');
        Route::get('/reports/guest-book/monthly', [\App\Http\Controllers\Admin\ReportController::class, 'guestBookMonthlyIndex'])->name('reports.guest-book.monthly');
        Route::get('/reports/guest-book/monthly/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportGuestBookMonthlyPdf'])->name('reports.guest-book.monthly.pdf');
        Route::get('/reports/guest-book/monthly/excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportGuestBookMonthlyExcel'])->name('reports.guest-book.monthly.excel');
        Route::get('/reports/monthly', [\App\Http\Controllers\Admin\ReportController::class, 'monthlyIndex'])->name('reports.monthly');
        Route::get('/reports/monthly/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportMonthlyPdf'])->name('reports.monthly.pdf');
        Route::get('/reports/monthly/excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportMonthlyExcel'])->name('reports.monthly.excel');
    });
});
