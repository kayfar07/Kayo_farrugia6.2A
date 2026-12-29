<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationContorller;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\jobListController;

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
    return redirect()->route('jobListings.index');
});
//app
Route::get('/application', [ApplicationContorller::class, 'index'])->name('application.index');
Route::get('/application/create', [ApplicationContorller::class, 'create'])->name('application.create');
Route::get('/application/{id}', [ApplicationContorller::class, 'show'])->name('application.show');
Route::post('/application', [ApplicationContorller::class, 'store'])->name('application.store');
Route::get('/application/{id}/edit', [ApplicationContorller::class, 'edit'])->name('application.edit');
Route::put('/application/{id}', [ApplicationContorller::class, 'update'])->name('application.update');
Route::delete('/application/{id}', [ApplicationContorller::class, 'destroy'])->name('application.destroy');

// Job 
Route::get('/jobListings', [jobListController::class, 'index'])->name('jobListings.index');
Route::get('/jobListings/create', [jobListController::class, 'create'])->name('jobListings.create');
Route::get('/jobListings/{id}', [jobListController::class, 'show'])->name('jobListings.show');
Route::post('/jobListings', [jobListController::class, 'store'])->name('jobListings.store');
Route::get('/jobListings/{id}/edit', [jobListController::class, 'edit'])->name('jobListings.edit');
Route::put('/jobListings/{id}', [jobListController::class, 'update'])->name('jobListings.update');
Route::delete('/jobListings/{id}', [jobListController::class, 'destroy'])->name('jobListings.destroy');

// Comp
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
Route::get('/companies/{id}', [CompanyController::class, 'show'])->name('companies.show');
Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
Route::get('/companies/{id}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
Route::put('/companies/{id}', [CompanyController::class, 'update'])->name('companies.update');
Route::delete('/companies/{id}', [CompanyController::class, 'destroy'])->name('companies.destroy');
