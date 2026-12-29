<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Services;

use Illuminate\Support\Facades\Log;

/**
 * Writes Laravel debug-level log entries only when DEBUG_LOG=1.
 */
class DebugLogService
{
    /**
     * Whether debug logging is enabled via config/app.php (DEBUG_LOG).
     *
     * @return bool True when DEBUG_LOG is 1
     */
    public static function isEnabled(): bool
    {
        try {
            return (bool) config('app.debug_logging', false);
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Log a debug message when DEBUG_LOG is enabled.
     *
     * @param  string  $message  Log message
     * @param  array<string, mixed>  $context  Optional context payload
     * @return void
     */
    public static function log(string $message, array $context = []): void
    {
        if (!self::isEnabled()) {
            return;
        }

        Log::debug($message, $context);
    }
}
