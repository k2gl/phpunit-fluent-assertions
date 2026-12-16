<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsNumeric;

use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isNumeric')]
final class IsNumericTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsNumeric(mixed $actual): void
    {
        // act
        fact($actual)->isNumeric();

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isNumeric();
    }

    public static function passingCases(): array
    {
        return [
            'numeric string' => ['42'],
            'scientific notation' => ['1.2e3'],
            'integer' => [42],
            'float' => [1.25],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'unit suffix' => ['42 kg'],
            'boolean' => [true],
            'empty string' => [''],
        ];
    }
}
