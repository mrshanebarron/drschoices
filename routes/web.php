<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/disability-insurance', [PageController::class, 'disabilityInsurance'])->name('disability');
Route::get('/disability-insurance/{slug}', [PageController::class, 'service'])->name('service');
Route::get('/life-insurance', [PageController::class, 'lifeInsurance'])->name('life');
Route::get('/group-health-insurance', [PageController::class, 'groupHealth'])->name('group-health');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'blogPost'])->name('blog.post');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/schedule', [PageController::class, 'schedule'])->name('schedule');
