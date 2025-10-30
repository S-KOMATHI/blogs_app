<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontendcontroller;
use App\Http\Controllers\aboutcontroller;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\studentcontroller;
Route::get('/',[frontendcontroller::class,'index'])->name('welcome');

Route::get('/about',[aboutcontroller::class,'index'])->name('about');

Route::get('/login',[logincontroller::class,'index'])->name('login');

Route::get('student',[studentcontroller::class, 'index'])->name('liststudent');

Route::post('/addstudent',[studentcontroller::class, 'store'])->name('add.blog');

