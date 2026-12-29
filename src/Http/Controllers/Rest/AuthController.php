<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Http\Controllers\Rest;

use App\Http\Controllers\Controller;
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\Trait\InvalidInput;
use GustavoUlyssea\LaravelCore\Models\Auth\Authenticate;
use GustavoUlyssea\LaravelCore\Models\Auth\CreateBearerToken;
use GustavoUlyssea\LaravelCore\Models\BearerToken;
use GustavoUlyssea\LaravelCore\Services\GoogleAuthService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    use InvalidInput;
    public const PARAM_EMAIL = 'email';
    public const PARAM_PASSWORD = 'password';
    public const PARAM_ID_TOKEN = 'id_token';

    public function auth(Request $request): Response
    {
        $email = $request->json()->get(self::PARAM_EMAIL);
        $password = $request->json()->get(self::PARAM_PASSWORD);
        if (!$email || !$password) {
            return $this->invalidInput();
        }
        if (!$customerId = Authenticate::auth($email, $password)) {
            return response()->json(
                [
                    'error' => 'Invalid credentials.'
                ],
                401
            );
        }
        $token = CreateBearerToken::create($customerId);
        return response()->json(
            [
                'token' => $token['token'],
//                'renew' => $token['renew'],
                'valid_time' => BearerToken::VALID_TIME
            ]
        );
    }

    public function googleAuth(Request $request): Response
    {
        $idToken = $request->json()->get(self::PARAM_ID_TOKEN);
        if (!$idToken) {
            return response()->json(
                [
                    'error' => 'Invalid credentials.'
                ],
                401
            );
        }
        $result = GoogleAuthService::auth($idToken);
        if (!$result) {
            return $this->invalidInput();
        }
        return response()->json(
            [
                'token' => $result,
                'valid_time' => BearerToken::VALID_TIME
            ]
        );
    }
}
