<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\PatronController;
use App\Http\Controllers\Admin\CirculationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\OpacController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatronAuthController;

/* DEFAULT ROUTE */
Route::get('/', function () {
    return redirect()->route('login'); // Redirect to login
});

/* AUTH ROUTES */
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/opac', [OpacController::class, 'index'])
        ->name('opac.index');

    Route::get('/opac/{id}', [OpacController::class, 'show'])
        ->name('opac.show');
});
/* ADMIN ROUTES (requires login) */
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', function () {
        return view('admin.books.index');
    })->name('dashboard');

    // CRUD resources
    Route::resource('books', BookController::class);
    Route::resource('patrons', PatronController::class);
    Route::resource('circulation', CirculationController::class);

    // RETURN BOOK
    Route::get('circulation/{id}/return', [CirculationController::class, 'returnBook'])
         ->name('circulation.return');

    // REPORTS
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/catalog', [ReportController::class, 'generateCatalogPDF'])->name('catalog');
        Route::get('/circulation', [ReportController::class, 'generateCirculationPDF'])->name('circulation');
        Route::get('/patrons', [ReportController::class, 'generatePatronsPDF'])->name('patrons');
    });
    Route::get('/patron/login', [PatronAuthController::class, 'showLogin'])
    ->name('patron.login');

Route::post('/patron/login', [PatronAuthController::class, 'login'])
    ->name('patron.login.submit');

Route::post('/patron/logout', [PatronAuthController::class, 'logout'])
    ->name('patron.logout');
});