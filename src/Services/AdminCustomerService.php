<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Services;

use GustavoUlyssea\LaravelCore\Api\AccountStatusInterface;
use GustavoUlyssea\LaravelCore\Models\Customer;
use GustavoUlyssea\LaravelCore\Repository\CustomerRepository;
use GustavoUlyssea\LaravelCore\Repository\PlanRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Admin provisioning and plan changes for customers.
 */
class AdminCustomerService
{
    private const SUSPENDED_PLAN_ID = 1;

    /**
     * Build JSON row for GET admin/email or null if missing.
     *
     * @param string $email
     * @return array<string, int|string>|null
     */
    public static function getCustomerRowByEmail(string $email): ?array
    {
        $email = self::normalizeEmail($email);
        if ($email === '') {
            return null;
        }
        $customer = CustomerRepository::findByEmail($email);
        if (!$customer) {
            return null;
        }

        $planId = $customer->getAttribute(Customer::PLAN_ID);

        return [
            'id' => (int) $customer->getAttribute(Customer::ID),
            'email' => (string) $customer->getAttribute(Customer::EMAIL),
            'plan_id' => $planId === null ? null : (int) $planId,
            'status' => (int) $customer->getAttribute(Customer::STATUS),
        ];
    }

    /**
     * Create customer or update plan_id when email already exists.
     *
     * @param string $email
     * @param int $planId
     * @return array{success: true}|array{success: false, message: string}
     */
    public static function createOrUpdateCustomerPlan(string $email, int $planId): array
    {
        $email = self::normalizeEmail($email);
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email'];
        }
        if ($planId < 1 || !PlanRepository::existsById($planId)) {
            return ['success' => false, 'message' => 'Invalid plan_id'];
        }

        $existing = CustomerRepository::findByEmail($email);
        if ($existing) {
            CustomerRepository::updateCustomerPlanId($existing, $planId);

            return ['success' => true];
        }

        $customer = new Customer();
        $customer->setAttribute(Customer::NAME, self::defaultNameFromEmail($email));
        $customer->setAttribute(Customer::EMAIL, $email);
        $customer->setAttribute(Customer::PASSWORD, Hash::make(Str::random(32)));
        $customer->setAttribute(Customer::PLAN_ID, $planId);
        $customer->setAttribute(Customer::STATUS, AccountStatusInterface::STATUS_ACTIVE);
        $customer->setAttribute(Customer::EMAIL_CONFIRMED, 1);
        $customer->setAttribute(Customer::EMAIL_CONFIRMATION_HASH, '');
        $customer->save();

        return ['success' => true];
    }

    /**
     * Move customer to the fixed free/suspended plan (plan_id = 1).
     *
     * @param string $email
     * @return array{success: true}|array{success: false, message: string}
     */
    public static function suspendCustomerByEmail(string $email): array
    {
        $email = self::normalizeEmail($email);
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email'];
        }
        if (!PlanRepository::existsById(self::SUSPENDED_PLAN_ID)) {
            return ['success' => false, 'message' => 'Suspend plan not configured'];
        }

        $customer = CustomerRepository::findByEmail($email);
        if (!$customer) {
            return ['success' => false, 'message' => 'Customer not found'];
        }

        CustomerRepository::updateCustomerPlanId($customer, self::SUSPENDED_PLAN_ID);

        return ['success' => true];
    }

    /**
     * @param string $email
     * @return string
     */
    private static function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    /**
     * @param string $email
     * @return string
     */
    private static function defaultNameFromEmail(string $email): string
    {
        $local = strstr($email, '@', true);

        return is_string($local) && $local !== '' ? $local : 'Customer';
    }
}
