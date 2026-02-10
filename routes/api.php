<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\PanelistApplicationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);
Route::post('password/forgot', [ForgotPasswordController::class, 'sendResetLink']);
Route::post('password/reset', [ResetPasswordController::class, 'resetPassword']);

Route::middleware('jwt-auth')->group(function(){
    Route::post('logout',[AuthController::class,'logout']);
    Route::get('/posts',[PostController::class,'index']);
    Route::post('/posts',[PostController::class,'store']);
    Route::get('/posts/{post}',[PostController::class,'show']);
    Route::put('/posts/{post}',[PostController::class,'update']);
    Route::delete('/posts/{post}',[PostController::class,'destroy']);
    Route::put('/posts/{post}/status',[PostController::class,'updateStatus']);
    Route::resource('/users',UserController::class);
    Route::get('/applications',[ApplicationController::class,'index']);
    Route::post('/posts/{post}/applications', [ApplicationController::class, 'store']);
    Route::get('/panelists', [PanelistApplicationController::class, 'index']);
   

   
    Route::put('applications/{application}/status',[ApplicationController::class,'update']);

    Route::get('/application/{application}/panelists', [ApplicationController::class, 'getAssignedPanelists']);

    Route::post('/application/{application}/assign-panelists',[ApplicationController::class,'assignPanelist']);

    
});


