<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Repository;

use GustavoUlyssea\LaravelCore\Api\PlanEavInterface;
use GustavoUlyssea\LaravelCore\Models\Plan;
use GustavoUlyssea\LaravelCore\Models\PlanEav;

class PlanRepository extends BaseRepository
{
    /**
     * Whether a plan row exists for the given primary key.
     *
     * @param int $planId
     * @return bool
     */
    public static function existsById(int $planId): bool
    {
        return Plan::query()->where(Plan::ID, '=', $planId)->exists();
    }

    public static function getPlanPriorityByCustomerId(int $customerId): string
    {
        return (string) Plan::query()->select(PlanEav::ATTRIBUTE_VALUE)
            ->join('plan_eavs', 'plan_eavs.plan_id', '=', 'plans.id')
            ->join('customers', 'customers.plan_id', '=', 'plans.id')
            ->where('plan_eavs.attribute_name', '=', PlanEavInterface::LLM_PRIORITY)
            ->where('customers.id', '=', $customerId)
            ->value(PlanEav::ATTRIBUTE_VALUE);
    }

    /**
     * Return one plan EAV value for the plan assigned to a customer.
     *
     * @param  int  $customerId  Customer primary key
     * @param  string  $attributeName  Attribute name (use PlanEavInterface constants)
     * @return string|null Stored value, or null when the customer or attribute is missing
     */
    public static function getPlanEavValueByCustomerId(int $customerId, string $attributeName): ?string
    {
        $value = Plan::query()->select(PlanEav::ATTRIBUTE_VALUE)
            ->join('plan_eavs', 'plan_eavs.plan_id', '=', 'plans.id')
            ->join('customers', 'customers.plan_id', '=', 'plans.id')
            ->where('plan_eavs.attribute_name', '=', $attributeName)
            ->where('customers.id', '=', $customerId)
            ->value(PlanEav::ATTRIBUTE_VALUE);

        if (is_int($value) || is_float($value)) {
            $value = (string) $value;
        }
        if (!is_string($value) || $value === '') {
            return null;
        }

        return $value;
    }
}
