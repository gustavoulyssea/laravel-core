<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Http\Controllers\Rest\Trait;

use GustavoUlyssea\LaravelCore\Models\BearerToken;
use Illuminate\Http\Request;

trait BearerTokenProcessor
{
    protected $bearerToken;
    public function getCustomerIdByToken(Request $request): int
    {
        if (!$token = $this->getBearerToken($request)) {
            return 0;
        }
        if (!$this->isTokenValid($token)) {
            return 0;
        }
        return (int)$this->bearerToken->customer_id;
    }

    /**
     * Get bearer token
     *
     * @param Request $request
     * @return string
     */
    public function getBearerToken(Request $request): string
    {
        if (!$authorization = $request->header('Authorization')) {
            return '';
        }
        return str_replace(['Bearer', ':', ' '], '', $authorization);
    }

    public function isTokenValid(string $bearerToken): string
    {
        if (!BearerToken::query()->where('token', '=', $bearerToken)->count()) {
            return false;
        }
        $this->bearerToken = BearerToken::query()->where('token', '=', $bearerToken)->first();
        if ($this->bearerToken->expires_at <= time()) {
            return false;
        }
        return true;
    }


    public function returnNotAuthenticated()
    {
        return response()->json(
            [
                'error' => 'Invalid credentials.'
            ],
            401
        );
    }
}
