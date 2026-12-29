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
use GustavoUlyssea\LaravelCore\Models\Auth\CreateAccount;
use GustavoUlyssea\LaravelCore\Models\Customer;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CreateAccountController extends Controller
{
    use InvalidInput;
    public const PARAM_EMAIL = 'email';
    public const PARAM_PASSWORD = 'password';
    public const PARAM_NAME = 'name';

    public function create(Request $request): Response
    {
        if (!$request->json()->has(self::PARAM_EMAIL) || $request->json()->get(self::PARAM_EMAIL) == '') {
            return response()->json(
                [
                    'msg' => 'Por favor insira um email válido.'
                ],
                400
            );
        }
        if (!$request->json()->has(self::PARAM_PASSWORD) || $request->json()->get(self::PARAM_PASSWORD) == '') {
            return response()->json(
                [
                    'msg' => 'Por favor insira uma senha.'
                ],
                400
            );
        }
        if (!$request->json()->has(self::PARAM_NAME) || $request->json()->get(self::PARAM_NAME) == ' ') {
            return response()->json(
                [
                    'msg' => 'Por favor insira um nome e sobrenome.'
                ],
                400
            );
        }

        $email = $request->json()->get(self::PARAM_EMAIL);
        $password = $request->json()->get(self::PARAM_PASSWORD);
        $name = $request->json()->get(self::PARAM_NAME);
        if (!$email || !$password || !$name || $name == ' ') {
            return $this->invalidInput();
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strpos($email, '+') !== false) {
            return response()->json(
                [
                    'msg' => 'Por favor insira um email válido.'
                ],
                400
            );
        }
        if (Customer::query()->where('email', '=', $email)->count()) {
            return response()->json(
                [
                    'msg' => 'Este email já existe em nosso banco de dados, faça login.'
                ],
                400
            );
        }
        CreateAccount::create($name, $email, $password);
        return response()->json(
            [
                'msg' => 'Conta criada com sucesso. Um email foi enviado contendo um link para confirmar seu endereço de email. Para prosseguir abra seu email e clique no link.'
            ]
        );
    }

}
