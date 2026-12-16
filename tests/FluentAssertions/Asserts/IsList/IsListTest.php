<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsList;

use ArrayIterator;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isList')]
final class IsListTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsList(mixed $actual): void
    {
        // act
        fact($actual)->isList();

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isList();
    }

    public static function passingCases(): array
    {
        return [
            'consecutive keys' => [['a', 'b']],
            'empty list' => [[]],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'sparse keys' => [[1 => 'a']],
            'reordered keys' => [[1 => 'a', 0 => 'b']],
            'string key' => [['name' => 'a']],
            'object' => [new ArrayIterator(['a'])],
        ];
    }
}
