<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', [StudentsController::class, 'index']) -> name('studentsRoute');

Route::get('/createstudent', [StudentsController::class, 'create']) -> name('createStudent');

Route::post('/create-student', [StudentsController::class, 'store']) -> name('storestudent');
