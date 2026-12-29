<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Services;

use Google_Client;
use GustavoUlyssea\LaravelCore\Models\Auth\CreateAccount;
use GustavoUlyssea\LaravelCore\Models\Auth\CreateBearerToken;
use GustavoUlyssea\LaravelCore\Models\Customer;
use Throwable;

class GoogleAuthService
{
    public static function auth(string $idToken): string
    {
        $payload = self::googleAuth($idToken);
        if ($payload) {
            return self::loginOrRegister($payload);
        }
        return '';
    }

    public static function loginOrRegister(string $email): string
    {
        $customer = Customer::query()->where(Customer::EMAIL, '=', $email)->first();
        if (!$customer) {
            CreateAccount::create(
                explode('@', $email)[0],
                $email,
                md5(uniqid().rand(1000000, 9999999)),
                true
            );
            $customer = Customer::query()->where(Customer::EMAIL, '=', $email)->first();
        }
        $token = CreateBearerToken::create($customer->getAttribute(Customer::ID));
        return $token['token'];
    }

    public static function googleAuth(string $idToken): string
    {
        try {
            $client = new Google_Client(['client_id' => env('GOOGLE_AUTH_CLIENT_ID')]);
            $payload = $client->verifyIdToken($idToken);
            if ($payload) {
                return $payload['email'];
            }
            DebugLogService::log('GoogleAuthService: id token verification returned empty payload');

            return '';
        } catch (Throwable $e) {
            DebugLogService::log('GoogleAuthService: id token verification exception', [
                'message' => $e->getMessage(),
            ]);

            return '';
        }
    }
}
