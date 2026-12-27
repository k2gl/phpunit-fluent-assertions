<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\ArrayContainsAssociativeArray;

use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'arrayContainsAssociativeArray')]
final class ArrayContainsAssociativeArrayTest extends FluentAssertionsTestCase
{
    #[DataProvider('arrayContainsDataProvider')]
    public function testArrayContainsAssociativeArray(array $data, array $values): void
    {
        // act
        fact($data)->arrayContainsAssociativeArray($values);

        // assert
        $this->correctAssertionExecuted();
    }

    public static function arrayContainsDataProvider(): array
    {
        return [
            ['data' => [], 'values' => []],
            ['data' => ['one'], 'values' => ['one']],
            ['data' => ['one', 'two'], 'values' => ['one']],
            ['data' => ['one' => 'two', 'three'], 'values' => ['one' => 'two']],
            ['data' => ['one' => 'two', 'three' => 'four'], 'values' => ['one' => 'two']],
            ['data' => ['items' => ['one', 'two']], 'values' => ['items' => ['one', 'two']]],
            ['data' => ['items' => ['one', 'two', 'three']], 'values' => ['items' => ['one', 'two']]],
            ['data' => ['items' => ['one', 'two', 'three']], 'values' => ['items' => ['one', 'two', 'three']]],
            ['data' => ['items' => ['one', 'two']], 'values' => ['items' => ['two']]],
            ['data' => ['items' => ['two', 'one']], 'values' => ['items' => ['one', 'two']]],
            ['data' => ['items' => [['id' => 1], ['id' => 2]]], 'values' => ['items' => [['id' => 2]]]],
            ['data' => ['items' => [null, 'one']], 'values' => ['items' => [null]]],
            ['data' => ['parent' => null], 'values' => ['parent' => null]],
            [
                'data' => ['a' => ['1', '2' => ['00' => '00', '11' => '111', '22' => '222'], '3']],
                'values' => ['a' => ['2' => ['11' => '111']]],
            ],
            [
                'data' => ['a' => ['type' => 'candy', 'color' => 'red'], 'b' => ['miss' => 'kiss', 'foo' => 'bar']],
                'values' => ['b' => ['foo' => 'bar', 'miss' => 'kiss'], 'a' => ['color' => 'red']],
            ],
        ];
    }

    #[DataProvider('arrayNotContainsDataProvider')]
    public function testFailsWhenValuesAreAbsent(mixed $data, mixed $values): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($data)->arrayContainsAssociativeArray($values);
    }

    public static function arrayNotContainsDataProvider(): array
    {
        return [
            ['data' => ['one' => 'two'], 'values' => ['one' => 'three']],
            ['data' => ['items' => ['one', 'two']], 'values' => ['items' => ['three']]],
            ['data' => ['items' => ['one']], 'values' => ['items' => ['one', 'one']]],
            ['data' => ['items' => ['one']], 'values' => ['items' => [null]]],
            ['data' => ['id' => 1], 'values' => ['parent' => null]],
            ['data' => ['id' => 1, 'parnet' => null], 'values' => ['parent' => null]],
            [
                'data' => ['a' => ['type' => 'candy', 'color' => 'red'], 'b' => ['miss' => 'kiss', 'foo' => 'bar']],
                'values' => ['b' => ['foo' => 'bar', 'miss' => 'kiss'], 'a' => ['color' => 'green']],
            ],
        ];
    }

    #[DataProvider('differences')]
    public function testReportsOnlyTheMismatchedBranch(array $actual, array $expected, string $diagnostic): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage($diagnostic);

        // act
        fact($actual)->arrayContainsAssociativeArray($expected);
    }

    public static function differences(): array
    {
        return [
            'strict comparison' => [
                ['meta' => ['user.id' => '1'], 'other' => 'unrelated'],
                ['meta' => ['user.id' => 1]],
                "Failed at ['meta']['user.id']. Expected 1, got '1'.",
            ],
            'missing null' => [
                ['meta' => ['value' => null]],
                ['meta' => ['other' => null]],
                "Failed at ['meta']['other']. Missing key. Expected NULL.",
            ],
            'duplicate list member' => [
                ['roles' => ['read', 'write']],
                ['roles' => ['read', 'read']],
                "Failed at ['roles']. No distinct match for expected list item 1 ('read').",
            ],
            'short list' => [
                ['roles' => ['read']],
                ['roles' => ['read', 'read']],
                "Failed at ['roles']. Expected at least 2 items, got 1.",
            ],
            'sparse keys' => [
                [5 => ['id' => 1]],
                [5 => ['id' => 2]],
                "Failed at [5]['id']. Expected 2, got 1.",
            ],
        ];
    }
}
