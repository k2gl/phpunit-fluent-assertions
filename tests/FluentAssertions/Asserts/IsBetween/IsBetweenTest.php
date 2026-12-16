<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsBetween;

use DateTimeImmutable;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isBetween')]
final class IsBetweenTest extends FluentAssertionsTestCase
{
    #[DataProvider('isBetweenDataProvider')]
    public function testIsBetween(mixed $variable, mixed $min, mixed $max): void
    {
        // act
        fact($variable)->isBetween($min, $max);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('notIsBetweenDataProvider')]
    public function testNotIsBetween(mixed $variable, mixed $min, mixed $max): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($variable)->isBetween($min, $max);
    }

    public static function isBetweenDataProvider(): array
    {
        return [
            [5, 1, 10],
            [1.5, 1.0, 2.0],
            [0, -1, 1],
            'inclusive date start' => [new DateTimeImmutable('2024-01-01T01:00:00+01:00'), '2024-01-01T00:00:00Z', '2024-02-01T00:00:00Z'],
            'inclusive date end' => [new DateTimeImmutable('2024-02-01T00:00:00Z'), new DateTimeImmutable('2024-01-01T00:00:00Z'), '2024-02-01T01:00:00+01:00'],
            'same instant at both ends' => [new DateTimeImmutable('2024-01-01T01:00:00+01:00'), '2024-01-01T00:00:00Z', '2024-01-01T00:00:00Z'],
        ];
    }

    public static function notIsBetweenDataProvider(): array
    {
        return [
            [15, 1, 10],
            [0.5, 1.0, 2.0],
            [-2, -1, 1],
            'microsecond past end' => [new DateTimeImmutable('2024-02-01T00:00:00.000001Z'), '2024-01-01T00:00:00Z', '2024-02-01T00:00:00Z'],
            'reversed dates' => [new DateTimeImmutable('2024-01-15T00:00:00Z'), '2024-02-01T00:00:00Z', '2024-01-01T00:00:00Z'],
            'date with numeric bounds' => [new DateTimeImmutable('2024-01-01T00:00:00Z'), 0, 10],
            'number with date bounds' => [5, new DateTimeImmutable('2024-01-01T00:00:00Z'), '2024-02-01T00:00:00Z'],
        ];
    }
}
