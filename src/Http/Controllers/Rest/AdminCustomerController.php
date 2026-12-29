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
use GustavoUlyssea\LaravelCore\Services\AdminCustomerService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin REST endpoints for customer lookup and plan changes.
 */
class AdminCustomerController extends Controller
{
    public const PARAM_EMAIL = 'email';

    public const PARAM_PLAN_ID = 'plan_id';

    /**
     * GET /rest/V1/admin/email/{email}
     *
     * @param Request $request
     * @param string $email URL-decoded email path segment
     * @return Response
     */
    public function getByEmail(Request $request, string $email): Response
    {
        $row = AdminCustomerService::getCustomerRowByEmail($email);
        if ($row === null) {
            return response()->json(['message' => 'not found'], 404);
        }

        return response()->json($row, 200);
    }

    /**
     * POST /rest/V1/admin/create
     *
     * @param Request $request
     * @return Response
     */
    public function create(Request $request): Response
    {
        return $this->respondCreateOrUnsuspend($request);
    }

    /**
     * POST /rest/V1/admin/unsuspend
     *
     * @param Request $request
     * @return Response
     */
    public function unsuspend(Request $request): Response
    {
        return $this->respondCreateOrUnsuspend($request);
    }

    /**
     * POST /rest/V1/admin/suspend
     *
     * @param Request $request
     * @return Response
     */
    public function suspend(Request $request): Response
    {
        if (!$request->json()->has(self::PARAM_EMAIL)) {
            return response()->json(['success' => false, 'message' => 'email is required'], 400);
        }
        $email = $request->json()->get(self::PARAM_EMAIL);
        if (!is_string($email)) {
            return response()->json(['success' => false, 'message' => 'Invalid email'], 400);
        }

        $result = AdminCustomerService::suspendCustomerByEmail($email);
        if ($result['success']) {
            return response()->json(['success' => true], 200);
        }

        return response()->json(
            ['success' => false, 'message' => $result['message']],
            400
        );
    }

    /**
     * Shared handler for create and unsuspend (same contract).
     *
     * @param Request $request
     * @return Response
     */
    private function respondCreateOrUnsuspend(Request $request): Response
    {
        if (!$request->json()->has(self::PARAM_EMAIL) || !$request->json()->has(self::PARAM_PLAN_ID)) {
            return response()->json(['success' => false, 'message' => 'email and plan_id are required'], 400);
        }
        $email = $request->json()->get(self::PARAM_EMAIL);
        $planIdRaw = $request->json()->get(self::PARAM_PLAN_ID);
        if (!is_string($email)) {
            return response()->json(['success' => false, 'message' => 'Invalid email'], 400);
        }
        if (!is_int($planIdRaw) && (!is_string($planIdRaw) || !is_numeric($planIdRaw))) {
            return response()->json(['success' => false, 'message' => 'Invalid plan_id'], 400);
        }
        $planId = (int) $planIdRaw;

        $result = AdminCustomerService::createOrUpdateCustomerPlan($email, $planId);
        if ($result['success']) {
            return response()->json(['success' => true], 200);
        }

        return response()->json(
            ['success' => false, 'message' => $result['message']],
            400
        );
    }
}
