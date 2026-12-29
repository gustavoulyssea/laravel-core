<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Models\Auth;

use GustavoUlyssea\LaravelCore\Models\Customer;
use GustavoUlyssea\LaravelCore\Models\Mail\ConfirmationEmail;
use Illuminate\Support\Facades\Hash;

class CreateAccount
{
    /**
     * Create customer account
     *
     * @param string $name
     * @param string $email
     * @param string $password
     * @param bool $passwordConfirmed
     *
     * @return bool
     */
    public static function create(
        string $name,
        string $email,
        string $password,
        bool $passwordConfirmed = false
    ): bool {
        if (Customer::query()->where(Customer::EMAIL, '=', $email)->count()) {
            return false;
        }
        $customer = new Customer();
        $customer->name = $name;
        $customer->email = $email;
        $customer->password = Hash::make($password);
        $customer->setAttribute(Customer::EMAIL_CONFIRMED, $passwordConfirmed ? 1 : 0);
        $customer->status = 1;
        $customer->save();
        if (!$passwordConfirmed) {
            ConfirmationEmail::send($customer->id);
        }
        return true;
    }
}
