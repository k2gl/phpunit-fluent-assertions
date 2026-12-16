<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsAtSameInstantAs;

use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isAtSameInstantAs')]
final class IsAtSameInstantAsTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsAtSameInstantAs(DateTimeInterface $actual, DateTimeInterface|string $expected): void
    {
        // act
        fact($actual)->isAtSameInstantAs($expected);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(DateTimeInterface $actual, DateTimeInterface|string $expected): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isAtSameInstantAs($expected);
    }

    public static function passingCases(): array
    {
        return [
            'same instant across zones' => [new DateTimeImmutable('2024-01-02T01:00:00.123456+02:00'), '2024-01-01T23:00:00.123456Z'],
            'same instant across mutability' => [new DateTimeImmutable('2024-01-01T00:00:00Z'), new DateTime('2024-01-01T00:00:00Z')],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'one microsecond later' => [new DateTimeImmutable('2024-01-01T00:00:00.123457Z'), '2024-01-01T00:00:00.123456Z'],
            'same local reading different instant' => [new DateTimeImmutable('2024-01-01T00:00:00+01:00'), '2024-01-01T00:00:00Z'],
        ];
    }
}
