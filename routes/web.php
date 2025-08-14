<?php

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// student routes
//Route::get('/students', [StudentController::class, 'index'])->name("students.index");
//Route::get("/students/create", [StudentController::class, 'create'])->name("students.create");
//Route::post('/students', [StudentController::class, 'store'])->name("students.store");
//Route::get("/students/{student}/edit", [StudentController::class, 'edit'])->name("students.edit");
//Route::put("/students/{student}", [StudentController::class, 'update'])->name("students.update");
//Route::get("/students/{student}", [StudentController::class, 'show'])->name("students.show");
//Route::delete("/students/{student}", [StudentController::class, 'destroy'])->name("students.destroy");
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::view('/', 'home')->name('home');
Route::resource('students', StudentController::class)->middleware('auth');
Route::resource('teachers', TeacherController::class)->middleware('auth');
Route::resource('subjects', SubjectController::class)->middleware('auth');
Route::resource('classrooms', ClassroomController::class)->middleware('auth');
