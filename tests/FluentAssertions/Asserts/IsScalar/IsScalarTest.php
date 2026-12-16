<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsScalar;

use stdClass;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isScalar')]
final class IsScalarTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsScalar(mixed $actual): void
    {
        // act
        fact($actual)->isScalar();

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isScalar();
    }

    public static function passingCases(): array
    {
        return [
            'string' => ['one'],
            'boolean' => [false],
            'integer' => [1],
            'float' => [1.5],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'null' => [null],
            'array' => [[]],
            'object' => [new stdClass],
        ];
    }
}
