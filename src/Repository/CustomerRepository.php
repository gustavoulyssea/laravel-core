<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

namespace GustavoUlyssea\LaravelCore\Repository;

use GustavoUlyssea\LaravelCore\Models\Customer;
use GustavoUlyssea\LaravelCore\Models\CustomerEav;
use Illuminate\Database\Eloquent\Model;

class CustomerRepository
{
    /**
     * @param int $customerId
     *
     * @return Model|null
     */
    public static function getById(int $customerId): ?\Illuminate\Database\Eloquent\Model
    {
        return Customer::query()->where('id', '=', $customerId)->first();
    }

    public static function getEavAttributes(int $customerId): array
    {
        $eavs = CustomerEav::query()->where(CustomerEav::CUSTOMER_ID, '=', $customerId)->get();
        $attributes = [];
        foreach ($eavs as $eav) {
            $attributes[$eav->getAttribute(CustomerEav::ATTRIBUTE_NAME)] = $eav->getAttribute(CustomerEav::ATTRIBUTE_VALUE);
        }
        return $attributes;
    }

    /**
     * Find customer by exact email match.
     *
     * @param string $email
     * @return Customer|null
     */
    public static function findByEmail(string $email): ?Customer
    {
        /** @var Customer|null $customer */
        $customer = Customer::query()->where(Customer::EMAIL, '=', $email)->first();

        return $customer;
    }

    /**
     * Persist plan_id change for a customer row.
     *
     * @param Customer $customer
     * @param int $planId
     * @return void
     */
    public static function updateCustomerPlanId(Customer $customer, int $planId): void
    {
        $customer->setAttribute(Customer::PLAN_ID, $planId);
        $customer->save();
    }
}
