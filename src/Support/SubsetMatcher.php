<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Support;

/**
 * Decides whether a document contains an expected subset.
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
    public static function matches(array $document, array $subset): bool
    {
        if (array_is_list($document) && array_is_list($subset)) {
            return count($subset) <= count($document) && self::unmatchedListIndex(
                document: $document,
                expected: $subset,
                matches: self::valueMatches(...),
            ) === null;
        }

        return array_all(
            $subset,
            static fn (mixed $value, int|string $key): bool => array_key_exists($key, $document)
                && self::valueMatches($document[$key], $value),
        );
    }

    private static function valueMatches(mixed $documentValue, mixed $expected): bool
    {
        if (is_array($documentValue) && is_array($expected)) {
            return self::matches($documentValue, $expected);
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
