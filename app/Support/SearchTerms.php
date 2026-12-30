<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Locale-scoped, whole-token search helpers shared by the product catalogue
 * and blog search so queries such as "loa" never match "load".
 */
class SearchTerms
{
    /**
     * Punctuation normalised to spaces before matching. Kept short so the SQL
     * expression stays shallow enough for SQLite's parser.
     *
     * @var list<string>
     */
    protected const PUNCTUATION = [',', '.', ';', ':', '-', '/', '(', ')'];

    /**
     * Split the query into lower-case word tokens.
     *
     * @return list<string>
     */
    public static function tokens(string $search): array
    {
        $search = trim(mb_strtolower($search));

        if ($search === '') {
            return [];
        }

        $search = str_replace(['%', '_'], '', $search);
        $parts = preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_unique(array_slice($parts, 0, 4)));
    }

    /**
     * SQL expression that lower-cases a column, turns punctuation into spaces
     * and pads the value with spaces so a single LIKE can match whole tokens.
     */
    public static function paddedColumn(string $column): string
    {
        $expression = "LOWER(COALESCE({$column}, ''))";

        foreach (self::PUNCTUATION as $character) {
            $expr = str_replace("'", "''", $character);
            $expression = "REPLACE({$expression}, '{$expr}', ' ')";
        }

        $driver = DB::connection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            return "CONCAT(' ', {$expression}, ' ')";
        }

        return "' ' || {$expression} || ' '";
    }

    /**
     * @return array{sql: string, bindings: list<string>}
     */
    public static function columnCondition(string $column, string $token): array
    {
        return [
            'sql' => self::paddedColumn($column).' LIKE ?',
            'bindings' => ['% '.$token.' %'],
        ];
    }

    /**
     * Constrain a query so the column contains the token as a complete word.
     */
    public static function whereColumnToken(Builder $query, string $column, string $token): Builder
    {
        $condition = self::columnCondition($column, $token);

        return $query->whereRaw($condition['sql'], $condition['bindings']);
    }
}
