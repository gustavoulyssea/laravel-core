<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Services;

use GustavoUlyssea\LaravelCore\Api\PlanEavInterface;
use GustavoUlyssea\LaravelCore\Models\Plan;
use GustavoUlyssea\LaravelCore\Models\PlanEav;

final class PlanListService
{
    /**
     * Monta a lista pública de planos com preços vindos do EAV (JSON da API REST).
     *
     * @return array{plans: list<array{id: int, name: string, price: float, price_usd: float}>}
     */
    public static function buildPublicList(): array
    {
        $plans = [];
        foreach (Plan::query()->orderBy(Plan::ID)->get() as $plan) {
            $id = (int) $plan->getAttribute(Plan::ID);
            $priceRaw = PlanEav::getEavAttribute($id, PlanEavInterface::PRICE);
            $priceUsdRaw = PlanEav::getEavAttribute($id, PlanEavInterface::PRICE_USD);
            $plans[] = [
                'id' => $id,
                'name' => (string) $plan->getAttribute(Plan::NAME),
                'price' => self::attributeValueToFloat($priceRaw),
                'price_usd' => self::attributeValueToFloat($priceUsdRaw),
            ];
        }

        return ['plans' => $plans];
    }

    private static function attributeValueToFloat(?string $raw): float
    {
        if ($raw === null || $raw === '') {
            return 0.0;
        }
        $normalized = str_replace(',', '.', $raw);

        return (float) $normalized;
    }
}
