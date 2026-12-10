<?php

use App\Http\Controllers\StudentController;
use App\Models\Notification;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('index');
// });

Route::get('/',  [StudentController::class, 'index']);
Route::get('/create',  [StudentController::class, 'create']);
Route::post('/create-student',  [StudentController::class, 'store']);

Route::get('notification',  [Notification::class, 'index']);
Route::get('notification/{type}',  [Notification::class, 'notification'])->name('notification');