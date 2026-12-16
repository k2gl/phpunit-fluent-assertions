<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\MatchesHex;

use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'matchesHex')]
final class MatchesHexTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testMatchesHex(mixed $actual, string $expected): void
    {
        // act
        fact($actual)->matchesHex($expected);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual, string $expected): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->matchesHex($expected);
    }

    public function testReportsTheDifference(): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage('Bytes differ at index 2. Expected 0xff (3 bytes), got 0xfe (3 bytes).');

        // act
        fact("\x02\x00\xfe")->matchesHex('0200ff');
    }

    public static function passingCases(): array
    {
        return [
            'raw bytes' => ["\x02\x00\xff", '0200ff'],
            'uppercase hex' => ["\xff", 'FF'],
            'empty' => ['', ''],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'different byte' => ["\x02\x00\xfe", '0200ff'],
            'longer expected input' => ["\x02\x00", '0200ff'],
            'longer actual input' => ["\x02\x00\xfe", '0200'],
            'odd number of digits' => ["\x02", '2'],
            'invalid digit' => ["\x02", '0x'],
            'integer subject' => [2, '02'],
        ];
    }
}
