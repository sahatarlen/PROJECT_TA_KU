<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerHome;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ControllerAbout;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/', [ControllerHome::class, 'index'])->middleware('auth')->name('home');
Route::post('/log_fingerprint', [ControllerHome::class, 'logFingerprint']);
// API endpoints for analytics and logs
Route::get('/analytics/data', [ControllerHome::class, 'analyticsData']);
Route::get('/logs/json', [ControllerHome::class, 'logsJson']);
Route::get('/logs/summary', [ControllerHome::class, 'logsSummary']);
Route::get('/logs/print', [ControllerHome::class, 'logsPrint']);