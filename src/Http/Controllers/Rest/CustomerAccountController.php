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
use GustavoUlyssea\LaravelCore\Http\Controllers\Rest\Trait\BearerTokenProcessor;
use GustavoUlyssea\LaravelCore\Api\AccountStatusInterface;
use GustavoUlyssea\LaravelCore\Models\Customer;
use Illuminate\Http\Request;

class CustomerAccountController extends Controller
{
    use BearerTokenProcessor;

    public function get(Request $request)
    {
        if (!$customerId = $this->getCustomerIdByToken($request)) {
            return response()->json(
                [
                    'valid' => false
                ],
                401
            );
        }
        $customerModel = Customer::query()->where('id', '=', $customerId)->first();
        $customer = [
            'id' => $customerModel->id,
            'name' => $customerModel->name,
            'email' => $customerModel->email,
            'status' => $this->getCustomerStatusTxt($customerModel->status)
        ];
        return response()->json(
            [
                'customer' => $customer
            ],
        );
    }

    private function getCustomerStatusTxt(int $status): string
    {
        switch ($status) {
            case AccountStatusInterface::STATUS_ACTIVE:
                return 'Ativo';
            case AccountStatusInterface::STATUS_PARTNER:
                return 'Parceiro';
            case AccountStatusInterface::STATUS_NEW:
                return 'Novo';
            default:
                return '';
        }
    }
}
