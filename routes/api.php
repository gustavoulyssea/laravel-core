<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\AdminCustomerController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\AuthController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\ConfirmEmailController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\CreateAccountController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\CustomerAccountController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\CustomerBillingSsoController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\CustomerDataController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\PlansController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\RenewTokenController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\RequestResetPasswordLink;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\ResetPasswordController;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\ValidateToken;
use GustavoUlyssea\LaravelCore\Http\Middleware\Rest\ValidateAdminBearer;
use GustavoUlyssea\LaravelCore\Http\Middleware\Rest\ValidateCustomerAccess;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '';
});

Route::prefix('rest/V1')->group(function (): void {
    Route::get('/customer/account', [CustomerAccountController::class, 'get']);
    Route::get('/customer/data', [CustomerDataController::class, 'get']);
    Route::get('/plans', [PlansController::class, 'index']);

    Route::middleware(ValidateAdminBearer::class)->group(function (): void {
        Route::get('/admin/email/{email}', [AdminCustomerController::class, 'getByEmail'])
            ->where('email', '[^/]+');
        Route::post('/admin/create', [AdminCustomerController::class, 'create']);
        Route::post('/admin/suspend', [AdminCustomerController::class, 'suspend']);
        Route::post('/admin/unsuspend', [AdminCustomerController::class, 'unsuspend']);
    });
});

Route::prefix('rest/V1')
    ->group(function () {
        Route::prefix('customer')->group(function () {
            Route::post('auth', [AuthController::class, 'auth']);
            Route::post('google-auth', [AuthController::class, 'googleAuth']);
            Route::post('create', [CreateAccountController::class, 'create']);
            Route::get('confirm-email/{hash}', [ConfirmEmailController::class, 'get']);
            Route::post('request-password-reset-link', [RequestResetPasswordLink::class, 'post']);
            Route::post('reset-password', [ResetPasswordController::class, 'post']);

            Route::middleware(ValidateCustomerAccess::class)->group(function () {
                Route::get('validate-token', [ValidateToken::class, 'get']);
                Route::post('renew', [RenewTokenController::class, 'auth']);
                Route::get('details', [CustomerDataController::class, 'get']);
                Route::get('account', [CustomerAccountController::class, 'get']);
                Route::get('billing/sso', [CustomerBillingSsoController::class, 'get']);
            });
        });
    });
