<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsIterable;

use ArrayIterator;
use stdClass;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isIterable')]
final class IsIterableTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsIterable(mixed $actual): void
    {
        // act
        fact($actual)->isIterable();

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isIterable();
    }

    public static function passingCases(): array
    {
        return [
            'array' => [[1]],
            'iterator' => [new ArrayIterator([1])],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'ordinary object' => [new stdClass],
            'string' => ['one'],
        ];
    }
}
