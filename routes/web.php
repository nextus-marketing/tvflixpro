<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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
    return view('Frontend.home');
})->name('home');

Route::get('/services', function () {
    return view('Frontend.services');
})->name('services');

Route::get('/about', function () {
    return view('Frontend.about');
})->name('about');

Route::get('/contact', function () {
    return view('Frontend.contact');
})->name('contact');

Route::get('/privacy-policy', function () {
    return view('Frontend.privacy-policy');
})->name('privacy-policy');

Route::get('/terms-and-conditions', function () {
    return view('Frontend.terms-and-condtions');
})->name('terms');

Route::get('/terms-and-condtions', function () {
    return view('Frontend.terms-and-condtions');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/backend.php';
require __DIR__ . '/frontend.php';
