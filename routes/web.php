<?php

use App\Http\Controllers\ReportCardPrintController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/features', 'frontend.features')->name('features');
Route::view('/pricing', 'frontend.pricing')->name('pricing');
Route::view('/about', 'frontend.about')->name('about');
Route::view('/contact', 'frontend.contact')->name('contact');

Route::get('/report-cards/{reportCard}/print', ReportCardPrintController::class)
    ->name('report-cards.print');
