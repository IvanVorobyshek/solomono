<?php

declare(strict_types=1);

namespace App;

class SortOrder
{
    public const PRICE_ASC  = 'price_asc';
    public const NAME_ASC  = 'name_asc';
    public const DATE_DESC = 'date_desc';

    public const DEFAULT = self::PRICE_ASC;

    public static function all(): array
    {
        return [self::PRICE_ASC, self::NAME_ASC, self::DATE_DESC];
    }

    public static function isValid(string $sort): bool
    {
        return in_array($sort, self::all(), true);
    }

    public static function normalize(?string $sort): string
    {
        return ($sort !== null && $sort !== '' && self::isValid($sort)) ? $sort : self::DEFAULT;
    }

    public static function labels(): array
    {
        return [
            self::PRICE_ASC  => 'Спочатку дешевші',
            self::NAME_ASC  => 'По алфавіту',
            self::DATE_DESC => 'Спочатку нові',
        ];
    }

    public static function orderByClause(string $sort): string
    {
        return match (self::normalize($sort)) {
            self::PRICE_ASC  => ' ORDER BY p.price ASC',
            self::NAME_ASC   => ' ORDER BY p.name ASC',
            self::DATE_DESC  => ' ORDER BY p.created_at DESC',
            default          => ' ORDER BY p.price ASC',
        };
    }
}