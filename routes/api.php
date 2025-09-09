<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Registration;
use App\Http\Controllers\Authorization;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;


Route::apiResource('/reg', Registration::class);
Route::apiResource('/auth', Authorization::class);


Route::apiResource('/blog', BlogController::class)->middleware('auth:sanctum');
Route::apiResource('/my-blog', UserController::class)->middleware('auth:sanctum');
