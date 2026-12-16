<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\ContainsExactlyInAnyOrder;

use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'containsExactlyInAnyOrder')]
final class ContainsExactlyInAnyOrderTest extends FluentAssertionsTestCase
{
    #[DataProvider('cases')]
    public function testComparesValuesStrictlyWithoutOrder(array $actual, array $expected, bool $passes): void
    {
        // assert
        if (! $passes) {
            $this->incorrectAssertionExpected();
        }

        // act
        fact($actual)->containsExactlyInAnyOrder($expected);

        // assert
        $this->correctAssertionExecuted();
    }

    public static function cases(): array
    {
        return [
            'reordered with duplicates' => [['b', 'a', 'a'], ['a', 'b', 'a'], true],
            'keys ignored' => [['x' => 'a'], ['y' => 'a'], true],
            'empty' => [[], [], true],
            'different multiplicity' => [['a', 'b', 'a'], ['b', 'b', 'a'], false],
            'nested exact matches' => [[['a' => 1], ['b' => 2]], [['b' => 2], ['a' => 1]], true],
            'nested field names differ' => [[['role' => 'admin']], [['status' => 'admin']], false],
            'nested order differs' => [[[1, 2]], [[2, 1]], false],
            'different types' => [[2, '1'], [1, 2], false],
        ];
    }
}
