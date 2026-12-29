<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

namespace GustavoUlyssea\LaravelCore\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    public const ID = 'id';
    public const NAME = 'name';
    public const EMAIL = 'email';
    public const PLAN_ID = 'plan_id';
    public const SESSION_ID = 'session_id';
    public const EMAIL_VERIFIED_AT = 'email_verified_at';
    public const PASSWORD = 'password';
    public const EMAIL_CONFIRMATION_HASH = 'email_confirmation_hash';
    public const REMEMBER_TOKEN = 'remember_token';
    public const STATUS = 'status';
    public const EMAIL_CONFIRMED = 'email_confirmed';

    protected $fillable = [
        self::NAME,
        self::EMAIL,
        self::PLAN_ID,
        self::SESSION_ID,
        self::EMAIL_VERIFIED_AT,
        self::PASSWORD,
        self::EMAIL_CONFIRMATION_HASH,
        self::REMEMBER_TOKEN,
        self::STATUS,
        self::EMAIL_CONFIRMED,
    ];

    use HasFactory;
}
