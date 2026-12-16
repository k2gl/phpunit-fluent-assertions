<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Support;

use stdClass;

/** @internal */
final class JsonComparison
{
    /**
     * Returns the first difference between two decoded JSON values.
     *
     * In subset comparisons, each expected list element must match a distinct
     * actual element. Object members absent from the expectation are ignored.
     */
    public static function difference(mixed $expected, mixed $actual, string $path = '', bool $subset = false): ?string
    {
        if ($expected instanceof stdClass && $actual instanceof stdClass) {
            return self::compareMembers(
                expected: get_object_vars($expected),
                actual: get_object_vars($actual),
                path: $path,
                subset: $subset,
            );
        }

        if (is_array($expected) && is_array($actual)) {
            if ($subset) {
                $index = SubsetMatcher::unmatchedListIndex(
                    document: $actual,
                    expected: $expected,
                    matches: static fn (mixed $candidate, mixed $item): bool => self::difference(
                        expected: $item,
                        actual: $candidate,
                        subset: true,
                    ) === null,
                );

                return $index === null ? null : self::at(
                    $path,
                    sprintf('No distinct match for expected list element %d (%s).', $index, self::describe($expected[$index])),
                );
            }

            return self::compareMembers(
                expected: $expected,
                actual: $actual,
                path: $path,
                subset: false,
            );
        }

        if ($expected === $actual || self::sameNumber($expected, $actual)) {
            return null;
        }

        return self::at($path, sprintf('Expected %s, got %s.', self::describe($expected), self::describe($actual)));
    }

    /** Returns the pointer to a number that overflowed during JSON decoding. */
    public static function nonFiniteNumberPath(mixed $value, string $path = ''): ?string
    {
        if (is_float($value) && ! is_finite($value)) {
            return $path;
        }

        if (! is_array($value) && ! $value instanceof stdClass) {
            return null;
        }

        $members = $value instanceof stdClass ? get_object_vars($value) : $value;

        foreach ($members as $key => $item) {
            $found = self::nonFiniteNumberPath($item, self::memberPath($path, $key));

            if ($found !== null) {
                return $found;
            }
        }

        return null;
    }

    public static function memberPath(string $path, string|int $key): string
    {
        return $path . '/' . strtr((string) $key, ['~' => '~0', '/' => '~1']);
    }

    /**
     * @param array<array-key, mixed> $expected
     * @param array<array-key, mixed> $actual
     */
    private static function compareMembers(array $expected, array $actual, string $path, bool $subset): ?string
    {
        foreach ($expected as $key => $value) {
            $member = self::memberPath($path, $key);

            if (! array_key_exists($key, $actual)) {
                return self::at($member, sprintf('Missing value. Expected %s.', self::describe($value)));
            }

            $difference = self::difference(
                expected: $value,
                actual: $actual[$key],
                path: $member,
                subset: $subset,
            );

            if ($difference !== null) {
                return $difference;
            }
        }

        if (! $subset) {
            foreach ($actual as $key => $value) {
                if (! array_key_exists($key, $expected)) {
                    return self::at(self::memberPath($path, $key), sprintf('Unexpected %s.', self::describe($value)));
                }
            }
        }

        return null;
    }

    private static function sameNumber(mixed $expected, mixed $actual): bool
    {
        if (is_float($expected)) {
            return self::sameInteger($actual, $expected);
        }

        return is_float($actual) && self::sameInteger($expected, $actual);
    }

    private static function sameInteger(mixed $integer, float $decimal): bool
    {
        if (! is_int($integer) || $decimal < PHP_INT_MIN || $decimal >= -(float) PHP_INT_MIN) {
            return false;
        }

        $converted = (int) $decimal;

        return $converted === $integer && (float) $converted === $decimal;
    }

    private static function at(string $path, string $description): string
    {
        return sprintf('Failed at %s. %s', $path === '' ? 'the document root' : $path, $description);
    }

    private static function describe(mixed $value): string
    {
        if ($value instanceof stdClass) {
            return 'object';
        }

        if (is_array($value)) {
            return 'array';
        }

        $type = get_debug_type($value);

        if (is_int($value) || is_float($value)) {
            $type = 'number';
        }

        return sprintf('%s %s', $type, json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: var_export($value, true));
    }
}
