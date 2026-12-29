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
use GustavoUlyssea\LaravelCore\Models\Mail\ResetPasswordEmail;
use Illuminate\Http\Request;

class RequestResetPasswordLink extends Controller
{
    public function post(Request $request)
    {
        if (!$request->json()->has('email')) {
            // Bora enrolar o espertinho
            sleep(3);
        } else if ($email = $request->json()->get('email')) {
            ResetPasswordEmail::send($email);
        } else {
            // Bora enrolar o espertinho
            sleep (3);
        }
        return response()->json(
            [
                'msg' => 'Um email contendo link para reset da senha foi enviado caso o email esteja cadastrado.'
            ]
        );
    }
}
