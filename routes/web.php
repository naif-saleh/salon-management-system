<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('cashier', 'pages.cashier')
        ->name('cashier');

    Route::view('services', 'pages.services')
        ->name('services');

    Route::view('employees', 'pages.employees')
        ->name('employees');

    Route::view('transactions', 'pages.transactions')
        ->name('transactions');

    Route::view('reports', 'pages.reports')
        ->name('reports');

    Route::view('reports/revenue', 'pages.reports-revenue')
        ->name('reports.revenue');

    Route::view('reports/employee-performance', 'pages.reports-employee-performance')
        ->name('reports.employee-performance');

    Route::view('reports/top-services', 'pages.reports-top-services')
        ->name('reports.top-services');

    Route::view('reports/payment-methods', 'pages.reports-payment-methods')
        ->name('reports.payment-methods');
});

require __DIR__.'/settings.php';
