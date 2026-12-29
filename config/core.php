<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Admin REST API bearer token
    |--------------------------------------------------------------------------
    |
    | Fixed secret used by middleware ValidateAdminBearer for /rest/V1/admin/*.
    |
    */
    'bearer_token' => (string) env('ADMIN_BEARER_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Admin customer id (session bearer)
    |--------------------------------------------------------------------------
    |
    | Customer primary key allowed to call admin routes protected by
    | ValidateAdminCustomer (e.g. GET /rest/V1/admin/usage).
    |
    */
    'customer_id' => (int) env('ADMIN_CUSTOMER_ID', 1),
];
