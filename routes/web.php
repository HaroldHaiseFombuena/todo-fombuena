<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/admin', function(){
    return view('admin.index');
});
Route::redirect('/', '/todos');
Route::resource('todos', TodoController::class);

Route::get('students', [StudentController::class, 'index']);
Route::get('student/{id}', [StudentController::class, 'show']);
Route::get('admin/student', [StudentController::class, 'adminIndex']);