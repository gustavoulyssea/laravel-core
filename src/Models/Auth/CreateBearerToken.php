<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Models\Auth;

use GustavoUlyssea\LaravelCore\Models\BearerToken;

class CreateBearerToken
{
    public static function create(int $customerId): array
    {
        $token = md5(uniqid().rand(1000000, 9999999));
        $renewToken = md5(uniqid().rand(1000000, 9999999));
        $bearerToken = new BearerToken();
        $bearerToken->customer_id = $customerId;
        $bearerToken->token = $token;
        $bearerToken->renew = $renewToken;
        $bearerToken->expires_at = time() + BearerToken::VALID_TIME;
        $bearerToken->save();
        return ['token' => $token, 'renew' => $renewToken];
    }

    public static function renew(string $renewToken): ?array
    {
        if (!BearerToken::query()->where('renew', '=', $renewToken)->count()) {
            return null;
        }
        $oldToken = BearerToken::query()->where('renew', '=', $renewToken)->first();
        return self::create($oldToken->customer_id);
    }
}
