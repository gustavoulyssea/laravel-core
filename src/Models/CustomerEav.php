<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

namespace GustavoUlyssea\LaravelCore\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerEav extends Model
{
    use HasFactory;

    public const ID = 'id';
    public const CUSTOMER_ID = 'customer_id';
    public const ATTRIBUTE_NAME = 'attribute_name';
    public const ATTRIBUTE_VALUE = 'attribute_value';

    public static function getEavAttribute(int $customerId, string $attributeName): ?string
    {
        return self::query()->where(self::CUSTOMER_ID, '=', $customerId)
            ->where(self::ATTRIBUTE_NAME, '=', $attributeName)
            ->first()?->getAttribute(self::ATTRIBUTE_VALUE);
    }

    public static function setEavAttribute(int $customerId, string $attributeName, string $attributeValue): void
    {
        if ($attribute = self::query()->where(self::CUSTOMER_ID, '=', $customerId)
        ->where(self::ATTRIBUTE_NAME, '=', $attributeName)->first()) {
            $attribute->setAttribute(self::ATTRIBUTE_VALUE, $attributeValue);
            $attribute->save();
            return;
        }
        $attribute = new self();
        $attribute->setAttribute(self::CUSTOMER_ID, $customerId);
        $attribute->setAttribute(self::ATTRIBUTE_NAME, $attributeName);
        $attribute->setAttribute(self::ATTRIBUTE_VALUE, $attributeValue);
        $attribute->save();
    }
}
