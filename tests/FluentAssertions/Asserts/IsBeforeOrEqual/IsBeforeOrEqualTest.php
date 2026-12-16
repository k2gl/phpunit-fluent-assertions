<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsBeforeOrEqual;

use DateTimeImmutable;
use DateTimeInterface;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isBeforeOrEqual')]
final class IsBeforeOrEqualTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsBeforeOrEqual(DateTimeInterface $actual, DateTimeInterface|string $expected): void
    {
        // act
        fact($actual)->isBeforeOrEqual($expected);

        // assert
        $this->correctAssertionsExecuted(expected: 2);
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(DateTimeInterface $actual, DateTimeInterface|string $expected): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isBeforeOrEqual($expected);
    }

    public static function passingCases(): array
    {
        return [
            'earlier by one microsecond' => [new DateTimeImmutable('2024-01-01T00:00:00.999999Z'), '2024-01-01T00:00:01Z'],
            'equal across zones' => [new DateTimeImmutable('2024-01-01T01:00:00+01:00'), '2024-01-01T00:00:00Z'],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'later by one microsecond' => [new DateTimeImmutable('2024-01-01T00:00:00.000001Z'), '2024-01-01T00:00:00Z'],
        ];
    }
}
