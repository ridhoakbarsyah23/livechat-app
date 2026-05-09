<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ApiController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [ChatController::class, 'registerPage']);

Route::get('/login', [AuthController::class, 'loginPage']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/register-chat', [ChatController::class, 'registerPage']);
Route::post('/register-chat', [ChatController::class, 'registerChat']);

Route::get('/queue/{id}', [ChatController::class, 'queue']);

Route::get('/livechat/{id}', [ChatController::class, 'livechat']);

Route::get('/generate-captcha', [ChatController::class, 'generateCaptcha']);

Route::post('/generate-token', [ApiController::class, 'generateToken']);
Route::post('/customer-items', [ApiController::class, 'customerItems']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (WAJIB LOGIN AGENT)
|--------------------------------------------------------------------------
*/

Route::middleware('agent.auth')->group(function () {

    Route::get('/workspace', [ChatController::class, 'workspace']);

    Route::get('/agent-chat/{id}', [ChatController::class, 'agentChat']);

    Route::get('/master-customers', [CustomerController::class, 'masterCustomers']);

});