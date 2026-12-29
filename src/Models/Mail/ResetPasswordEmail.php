<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

namespace GustavoUlyssea\LaravelCore\Models\Mail;

use GustavoUlyssea\LaravelCore\Mail\PasswordResetLink;
use GustavoUlyssea\LaravelCore\Models\Customer;
use Illuminate\Support\Facades\Mail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ResetPasswordEmail
{
    public static function send(string $email): void
    {
        if ($customer = Customer::query()->where('email', '=', $email)->first()) {
            $hash = md5(uniqid() . rand(1000000, 9999999));
            $customer->reset_password_token = $hash;
            $customer->save();

            Mail::to($customer->email)->send(new PasswordResetLink([
                'reset_hash' => $hash
            ]));
        } else {
            // As if were sending email ho ho ho
            sleep(3);
        }
    }

}
