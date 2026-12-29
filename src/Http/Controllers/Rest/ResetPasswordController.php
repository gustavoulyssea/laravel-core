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
use GustavoUlyssea\LaravelCore\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function post(Request $request)
    {
        if (!$request->json()->has('hash')
            || !$hash = $request->json()->get('hash')) {
            return response()->json(
                [
                    'msg' => 'Link inválido.'
                ]
            );
        }
        if (!$request->json()->has('password')
            || !$password = $request->json()->get('password')) {
            return response()->json(
                [
                    'msg' => 'Senha inválida.'
                ]
            );
        }

        if (!$customer = Customer::query()->where('reset_password_token', '=', $hash)->first()) {
            return response()->json(
                [
                    'msg' => 'Link inválido.'
                ]
            );
        }
        $customer->reset_password_token = md5(uniqid() . rand(1000000, 9999999));
        $customer->password = Hash::make($password);
        $customer->save();

        return response()->json(
            [
                'msg' => 'Sua senha foi alterada. <a href="'. url('form-login') . '">Clique aqui</a> para fazer login'
            ]
        );
    }
}
