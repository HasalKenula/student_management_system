<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});


// Route::get('/student/all', function () {
//     return view('student.index');
// });


Route::get('/student/all',[StudentController::class, 'index'])->name('student.name');
Route::get('/student/create',[StudentController::class, 'create'])->name('student.create');
Route::post('/student/store',[StudentController::class, 'store'])->name('student.store');