<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;




/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return redirect('/register');

});

Route::get('/register',
    [AuthController::class, 'register']);

Route::post('/register-user',
    [AuthController::class, 'registerUser']);

Route::get('/login',
    [AuthController::class, 'login'])
    ->name('login');

Route::post('/login-user',
    [AuthController::class, 'loginUser']);

Route::get('/logout',
    [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard',
        [TaskController::class, 'index']);

    Route::get('/admin/dashboard',
        [TaskController::class, 'adminDashboard'])
        ->middleware('admin');

    Route::get('/admin/users',
        [UserController::class, 'index']);

    Route::post('/admin/users/{user}/role',
        [UserController::class, 'updateRole']);

    Route::post('/admin/users/{user}/delete',
        [UserController::class, 'destroy']);

    Route::get('/reports',
        [TaskController::class, 'report']);

    Route::get('/task/create',
        [TaskController::class, 'create']);

    Route::post('/task/store',
        [TaskController::class, 'store']);

    Route::get('/task/edit/{task}',
        [TaskController::class, 'edit']);

    Route::post('/task/update/{task}',
        [TaskController::class, 'update']);

    Route::get('/task/delete/{task}',
        [TaskController::class, 'destroy']);

    Route::get('/attachments/{attachment}/download',
        [TaskController::class, 'downloadAttachment']);

});
