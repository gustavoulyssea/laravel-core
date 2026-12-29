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
use GustavoUlyssea\LaravelCore\Models\Customer;
use GustavoUlyssea\LaravelCore\Services\DebugLogService;
use GustavoUlyssea\LaravelCore\Services\WhmcsService;
use Illuminate\Http\Request;

class CustomerBillingSsoController extends Controller
{
    use BearerTokenProcessor;

    public function get(Request $request)
    {
        if (!$customerId = $this->getCustomerIdByToken($request)) {
            return response()->json(['valid' => false], 401);
        }

        $customer = Customer::query()->find($customerId);
        if ($customer === null) {
            return response()->json(['error' => 'Customer not found.'], 404);
        }

        $whmcs = WhmcsService::getClientByEmail($customer->email);
        if (($whmcs['result'] ?? '') !== 'success') {
            DebugLogService::log('CustomerBillingSsoController: WHMCS GetClients failed', [
                'customer_id' => (int) $customerId,
                'result' => $whmcs['result'] ?? null,
            ]);

            return response()->json(
                ['error' => 'Não foi possível contactar o sistema de faturação.'],
                502,
            );
        }

        $clientId = WhmcsService::firstClientIdFromGetClients($whmcs);
        if ($clientId === null) {
            DebugLogService::log('CustomerBillingSsoController: WHMCS client not found for email', [
                'customer_id' => (int) $customerId,
            ]);

            return response()->json(
                [
                    'error' => 'Ainda não existe cliente de faturação com este e-mail. Utilize o mesmo e-mail na compra ou contacte o suporte.',
                ],
                404,
            );
        }

        $url = WhmcsService::generateSsoLink($clientId);
        if ($url === '') {
            DebugLogService::log('CustomerBillingSsoController: WHMCS SSO token failed', [
                'customer_id' => (int) $customerId,
                'whmcs_client_id' => $clientId,
            ]);

            return response()->json(
                ['error' => 'Não foi possível abrir a área de faturação (SSO).'],
                502,
            );
        }

        return response()->json(['redirect_url' => $url]);
    }
}
