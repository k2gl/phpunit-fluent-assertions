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

    #[DataProvider('diagnostics')]
    public function testReportsFirstMissingAndUnexpectedOccurrence(array $actual, array $expected, string $diagnostic): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage($diagnostic);

        // act
        fact($actual)->containsExactlyInAnyOrder($expected);
    }

    public static function diagnostics(): array
    {
        return [
            'duplicate' => [['a', 'b', 'a'], ['b', 'b', 'a'], "Missing 'b' at expected key 1. Unexpected 'a' at actual key 2."],
            'strict type' => [['left' => '2'], ['right' => 2], "Missing 2 at expected key 'right'. Unexpected '2' at actual key 'left'."],
            'missing null' => [[], [null], 'Missing NULL at expected key 0.'],
            'unexpected false' => [[false, 1], [1], 'Unexpected false at actual key 0.'],
            'nested values' => [[['id' => 2]], [['id' => 1]], "Missing ['id' => 1] at expected key 0. Unexpected ['id' => 2] at actual key 0."],
            'later values matched' => [[1, 3], [7, 1], 'Missing 7 at expected key 0. Unexpected 3 at actual key 1.'],
        ];
    }

    public function testPreservesCustomFailureMessage(): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage('Unexpected roles');

        // act
        fact(['read'])->containsExactlyInAnyOrder(['write'], message: 'Unexpected roles');
    }
}
