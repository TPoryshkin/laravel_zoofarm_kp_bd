<?php

use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FeedingController;
use App\Http\Controllers\FeedReceiptController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TaxonController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkLogController;
use App\Http\Controllers\WorkTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Зміна даних: адміністратор і зоотехнік
    Route::middleware('can:edit')->group(function () {
        Route::resource('taxa', TaxonController::class)->except(['index', 'show']);
        Route::post('taxa/{taxon}/feed-norms', [TaxonController::class, 'storeFeedNorm']);
        Route::delete('taxa/{taxon}/feed-norms/{feed}', [TaxonController::class, 'destroyFeedNorm']);
        Route::post('taxa/{taxon}/work-norms', [TaxonController::class, 'storeWorkNorm']);
        Route::delete('taxa/{taxon}/work-norms/{workType}', [TaxonController::class, 'destroyWorkNorm']);
        Route::resource('animals', AnimalController::class)->except(['index', 'show']);
        Route::post('animals/{animal}/move', [AnimalController::class, 'move']);
        Route::resource('rooms', RoomController::class)->except(['index', 'show']);
        Route::resource('feeds', FeedController::class)->except(['index', 'show']);
        Route::resource('work-types', WorkTypeController::class)->except(['index', 'show']);
        Route::resource('employees', EmployeeController::class)->except(['index', 'show']);
        Route::resource('suppliers', SupplierController::class)->except(['index', 'show']);
        Route::resource('receipts', FeedReceiptController::class)->only(['create', 'store', 'destroy']);
        Route::resource('feedings', FeedingController::class)->only(['create', 'store', 'destroy']);
        Route::resource('work-logs', WorkLogController::class)->only(['create', 'store', 'destroy']);
    });

    // Перегляд: усі автентифіковані користувачі
    Route::get('taxa', [TaxonController::class, 'index']);
    Route::get('taxa/{taxon}', [TaxonController::class, 'show']);
    Route::get('animals', [AnimalController::class, 'index']);
    Route::get('animals/{animal}', [AnimalController::class, 'show']);
    Route::get('rooms', [RoomController::class, 'index']);
    Route::get('feeds', [FeedController::class, 'index']);
    Route::get('work-types', [WorkTypeController::class, 'index']);
    Route::get('employees', [EmployeeController::class, 'index']);
    Route::get('suppliers', [SupplierController::class, 'index']);
    Route::get('receipts', [FeedReceiptController::class, 'index']);
    Route::get('feedings', [FeedingController::class, 'index']);
    Route::get('work-logs', [WorkLogController::class, 'index']);

    Route::get('reports/purchases', [ReportController::class, 'purchases']);
    Route::get('reports/works', [ReportController::class, 'works']);
    Route::get('reports/schedule', [ReportController::class, 'schedule']);

    // Керування користувачами: лише адміністратор
    Route::resource('users', UserController::class)->except(['show'])->middleware('can:admin');
});
