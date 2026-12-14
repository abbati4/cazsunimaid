<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/projects/{project}', [PageController::class, 'project'])->name('projects.show');
Route::get('/partnerships', [PageController::class, 'partners'])->name('partners');
Route::get('/news', [PageController::class, 'news'])->name('news');
Route::get('/news/{post}', [PageController::class, 'post'])->name('news.show');
Route::get('/publications', [PageController::class, 'publications'])->name('publications');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
