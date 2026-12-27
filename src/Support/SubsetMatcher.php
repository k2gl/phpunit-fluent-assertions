<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Support;

/**
 * Finds the first difference when matching an expected subset.
 *
 * Shared by the array and JSON subset assertions so both answer the question the same way.
 *
 * Each expected map key must hold a matching value. Extra keys are allowed.
 * An expected list item may match at any position. Each match uses a distinct item.
 *
 * @internal
 */
final class SubsetMatcher
{
    /**
     * @param array<array-key, mixed> $document
     * @param array<array-key, mixed> $subset
     */
    public static function difference(array $document, array $subset, string $path = ''): ?string
    {
        if (array_is_list($document) && array_is_list($subset)) {
            if (count($subset) > count($document)) {
                return sprintf('Failed at %s. Expected at least %d items, got %d.', $path ?: 'the root', count($subset), count($document));
            }

            $index = self::unmatchedListIndex(
                document: $document,
                expected: $subset,
                matches: self::valueMatches(...),
            );

            return $index === null ? null : sprintf(
                'Failed at %s. No distinct match for expected list item %d (%s).',
                $path ?: 'the root',
                $index,
                ArrayValue::describe($subset[$index]),
            );
        }

        foreach ($subset as $key => $expected) {
            $member = $path . '[' . ArrayValue::describe($key) . ']';

            if (! array_key_exists($key, $document)) {
                return sprintf('Failed at %s. Missing key. Expected %s.', $member, ArrayValue::describe($expected));
            }

            $actual = $document[$key];

            if (is_array($actual) && is_array($expected)) {
                $difference = self::difference($actual, $expected, $member);

                if ($difference !== null) {
                    return $difference;
                }
            } elseif ($actual !== $expected) {
                return sprintf('Failed at %s. Expected %s, got %s.', $member, ArrayValue::describe($expected), ArrayValue::describe($actual));
            }
        }

        return null;
    }

    private static function valueMatches(mixed $documentValue, mixed $expected): bool
    {
        if (is_array($documentValue) && is_array($expected)) {
            return self::difference($documentValue, $expected) === null;
        }

        return $documentValue === $expected;
    }

    /**
     * Returns the first expected index that cannot be assigned a distinct actual value.
     *
     * @param array<array-key, mixed> $document
     * @param array<array-key, mixed> $expected
     * @param callable(mixed, mixed): bool $matches
     */
    public static function unmatchedListIndex(array $document, array $expected, callable $matches): ?int
    {
        $owners = [];
        $candidates = [];

        foreach (array_values($expected) as $index => $item) {
            $candidates[$index] = [];

            foreach ($document as $position => $candidate) {
                if ($matches($candidate, $item)) {
                    $candidates[$index][] = $position;
                }
            }

            $visited = [];

            if (! self::assign(
                index: $index,
                candidates: $candidates,
                owners: $owners,
                visited: $visited,
            )) {
                return $index;
            }
        }

        return null;
    }

    /**
     * Moves earlier matches when they occupy the only slot a new item can use.
     *
     * @param array<int, list<array-key>> $candidates
     * @param array<array-key, int> $owners
     * @param array<array-key, true> $visited
     */
    private static function assign(int $index, array $candidates, array &$owners, array &$visited): bool
    {
        foreach ($candidates[$index] as $position) {
            if (isset($visited[$position])) {
                continue;
            }

            $visited[$position] = true;

            if (! isset($owners[$position]) || self::assign(
                index: $owners[$position],
                candidates: $candidates,
                owners: $owners,
                visited: $visited,
            )) {
                $owners[$position] = $index;

                return true;
            }
        }

        return false;
    }
}
