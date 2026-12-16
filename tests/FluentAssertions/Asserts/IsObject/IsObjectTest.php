<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsObject;

use stdClass;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isObject')]
final class IsObjectTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsObject(mixed $actual): void
    {
        // act
        fact($actual)->isObject();

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isObject();
    }

    public static function passingCases(): array
    {
        return [
            'object' => [new stdClass],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'array' => [[]],
            'class name' => [stdClass::class],
        ];
    }
}
