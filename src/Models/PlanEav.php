<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

declare(strict_types=1);

namespace GustavoUlyssea\LaravelCore\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanEav extends Model
{
    use HasFactory;

    public const ID = 'id';

    public const PLAN_ID = 'plan_id';

    public const ATTRIBUTE_NAME = 'attribute_name';

    public const ATTRIBUTE_VALUE = 'attribute_value';

    public const CREATED_AT = 'created_at';

    public const UPDATED_AT = 'updated_at';

    protected $fillable = [
        self::PLAN_ID,
        self::ATTRIBUTE_NAME,
        self::ATTRIBUTE_VALUE,
    ];

    /**
     * Return all EAV attribute values for a plan.
     *
     * @param  int  $planId  Plan primary key
     * @return array<string, string> Map of attribute_name => attribute_value
     */
    public static function getEavAttributes(int $planId): array
    {
        $rows = self::query()->where(self::PLAN_ID, '=', $planId)->get();
        $out = [];
        foreach ($rows as $row) {
            $out[$row->getAttribute(self::ATTRIBUTE_NAME)] = $row->getAttribute(self::ATTRIBUTE_VALUE);
        }

        return $out;
    }

    /**
     * Return a single EAV attribute value for a plan.
     *
     * @param  int  $planId  Plan primary key
     * @param  string  $attributeName  Attribute name (use PlanEavInterface constants)
     * @return string|null Stored value or null
     */
    public static function getEavAttribute(int $planId, string $attributeName): ?string
    {
        return self::query()
            ->where(self::PLAN_ID, '=', $planId)
            ->where(self::ATTRIBUTE_NAME, '=', $attributeName)
            ->first()?->getAttribute(self::ATTRIBUTE_VALUE);
    }

    /**
     * Insert or update an EAV attribute for a plan.
     *
     * @param  int  $planId  Plan primary key
     * @param  string  $attributeName  Attribute name (use PlanEavInterface constants)
     * @param  string  $attributeValue  Value to persist
     */
    public static function setEavAttribute(int $planId, string $attributeName, string $attributeValue): void
    {
        $existing = self::query()
            ->where(self::PLAN_ID, '=', $planId)
            ->where(self::ATTRIBUTE_NAME, '=', $attributeName)
            ->first();
        if ($existing) {
            $existing->setAttribute(self::ATTRIBUTE_VALUE, $attributeValue);
            $existing->save();

            return;
        }
        $row = new self;
        $row->setAttribute(self::PLAN_ID, $planId);
        $row->setAttribute(self::ATTRIBUTE_NAME, $attributeName);
        $row->setAttribute(self::ATTRIBUTE_VALUE, $attributeValue);
        $row->save();
    }
}
