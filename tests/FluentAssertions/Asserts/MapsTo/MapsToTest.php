<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\MapsTo;

use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'mapsTo')]
final class MapsToTest extends FluentAssertionsTestCase
{
    public function testComparesExtractedValuesInIterationOrder(): void
    {
        // act
        fact(['first' => ['id' => 2], 'second' => ['id' => 1]])
            ->mapsTo([2, 1], by: static fn (array $row) => $row['id']);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('mismatches')]
    public function testReportsAMismatch(array $expected, string $message): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage($message);

        // act
        fact([['id' => 2], ['id' => 1]])->mapsTo($expected, by: static fn (array $row) => $row['id']);
    }

    public static function mismatches(): array
    {
        return [
            'reordered results' => [[1, 2], 'Mapped value at index 0 differs.'],
            'mismatched type' => [[2, '1'], 'Mapped value at index 1 differs.'],
            'wrong count' => [[2], 'Expected 1 items to map, got 2.'],
        ];
    }

    public function testReportsTheSourceKeyOfAMappedMismatch(): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage("Mapped value at index 1 differs. Source key 'reviewer'.");

        // act
        fact(['owner' => ['id' => 1], 'reviewer' => ['id' => 3]])
            ->mapsTo([1, 2], by: static fn (array $row) => $row['id']);
    }
}
