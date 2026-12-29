<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Services;

use Illuminate\Support\Facades\Http;

class WhmcsService
{
    public const API_ENDPOINT = '/includes/api.php';

    /**
     * @param string $email
     *
     * @return array
     */
    /*
 {
    "result": "success",
    "totalresults": 1,
    "startnumber": 0,
    "numreturned": 1,
    "clients": {
        "client": [
            {
                "id": 1,
                "firstname": "Gustavo",
                "lastname": "Ulyssea",
                "companyname": "",
                "email": "gustavo.ulyssea@gmail.com",
                "datecreated": "2026-04-16",
                "groupid": 0,
                "status": "Active"
            }
        ]
    }
}
     */
    public static function getClientByEmail(string $email): array
    {
        return self::callApi('GetClients', ['search' => $email]);
    }

    public static function generateSsoLink(int $clientId): string
    {
        $result = self::callApi('CreateSsoToken', ['client_id' => $clientId]);
        if (isset($result['redirect_url'])) {
            return $result['redirect_url'];
        }
        return '';
    }

    /**
     * Extrai o ID do primeiro cliente a partir da resposta JSON de GetClients (WHMCS).
     *
     * @param array<string, mixed> $payload
     */
    public static function firstClientIdFromGetClients(array $payload): ?int
    {
        $clients = $payload['clients'] ?? null;
        if (!is_array($clients)) {
            return null;
        }
        $client = $clients['client'] ?? null;
        if (is_array($client) && isset($client['id'])) {
            return (int) $client['id'];
        }
        if (is_array($client) && isset($client[0]) && is_array($client[0]) && isset($client[0]['id'])) {
            return (int) $client[0]['id'];
        }

        return null;
    }

    protected static function callApi(string $action, array $input = []): array
    {
        $postfields = [
            'identifier' => getenv('WHMCS_IDENTIFIER'),
            'secret' => getenv('WHMCS_SECRET'),
            'action' => $action,
            'responsetype' => 'json',
        ];

        $postfields = array_merge($input, $postfields);

        $response = Http::asForm()->post(getenv('WHMCS_URL') . self::API_ENDPOINT, $postfields);
        if (!$response->successful()) {
            DebugLogService::log('WhmcsService: API HTTP failure', [
                'action' => $action,
                'status' => $response->status(),
            ]);
        }

        $json = $response->json();
        if (!is_array($json)) {
            DebugLogService::log('WhmcsService: API invalid JSON', [
                'action' => $action,
            ]);

            return [];
        }

        return $json;
    }
}
