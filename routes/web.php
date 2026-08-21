<?php

use App\Http\Controllers\DivisionController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/bidang-alam', [DivisionController::class, 'nature'])->name('division.nature');
Route::get('/bidang-seni-organisasi', [DivisionController::class, 'artOrg'])->name('division.art_org');
Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('registration.store');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');

