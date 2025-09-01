<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InternController;

// الصفحة الرئيسية
Route::get('/', function () {
    return view('home');
})->name('home');

// صفحات ثابتة باستخدام Route::view
Route::view('/about', 'about')->name('about');
Route::view('/internship', 'internship')->name('internship');
Route::view('/apply', 'apply')->name('apply');

// صفحة التواصل (عرض النموذج)
Route::get('/contact', [ContactController::class, 'show'])->name('contact');

// استقبال بيانات النموذج (POST)
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// صفحة المتدربين
Route::get('/interns', [InternController::class, 'index'])->name('interns');
