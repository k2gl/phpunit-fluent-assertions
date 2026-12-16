<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsWithinSecondsOf;

use DateTimeImmutable;
use DateTimeInterface;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isWithinSecondsOf')]
final class IsWithinSecondsOfTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsWithinSecondsOf(DateTimeInterface $actual, string $expected, int|float $seconds): void
    {
        // act
        fact($actual)->isWithinSecondsOf($expected, seconds: $seconds);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(DateTimeInterface $actual, string $expected, int|float $seconds): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isWithinSecondsOf($expected, seconds: $seconds);
    }

    public function testReportsTheDifference(): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage('Expected a time difference of at most 0.001 seconds, got 0.001001 seconds.');

        // act
        fact(new DateTimeImmutable('2024-01-01T00:00:00.001001Z'))
            ->isWithinSecondsOf('2024-01-01T00:00:00Z', seconds: 0.001);
    }

    public static function passingCases(): array
    {
        return [
            'at the tolerance across seconds' => [new DateTimeImmutable('2024-01-01T00:00:00.999Z'), '2024-01-01T00:00:01Z', 0.001],
            'later than reference' => [new DateTimeImmutable('2024-01-01T00:00:01Z'), '2024-01-01T00:00:00.999Z', 0.001],
            'across Unix epoch' => [new DateTimeImmutable('1969-12-31T23:59:59.999999Z'), '1970-01-01T00:00:00Z', 0.000001],
            'zero tolerance for same instant' => [new DateTimeImmutable('2024-01-01T01:00:00+01:00'), '2024-01-01T00:00:00Z', 0],
            'large integral tolerance' => [new DateTimeImmutable('@20000000000'), '1970-01-01T00:00:00Z', 20_000_000_000],
            'at a second and a microsecond' => [new DateTimeImmutable('2024-01-01T00:00:01.000001Z'), '2024-01-01T00:00:00Z', 1.000001],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'one microsecond outside tolerance' => [new DateTimeImmutable('2024-01-01T00:00:00.998999Z'), '2024-01-01T00:00:01Z', 0.001],
            'less than one microsecond' => [new DateTimeImmutable('2024-01-01T00:00:00.000001Z'), '2024-01-01T00:00:00Z', 0.0000009],
            'one microsecond over a large integral tolerance' => [new DateTimeImmutable('2603-10-11T11:33:20.000001Z'), '1970-01-01T00:00:00Z', 20_000_000_000],
            'negative tolerance' => [new DateTimeImmutable('2024-01-01T00:00:00Z'), '2024-01-01T00:00:00Z', -1],
            'infinite tolerance' => [new DateTimeImmutable('2024-01-01T00:00:00Z'), '2024-01-01T00:00:00Z', INF],
        ];
    }
}
