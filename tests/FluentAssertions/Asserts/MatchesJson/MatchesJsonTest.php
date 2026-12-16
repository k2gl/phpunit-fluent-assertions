<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\MatchesJson;

use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'matchesJson')]
final class MatchesJsonTest extends FluentAssertionsTestCase
{
    public function testReportsThePathAndTypes(): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage('Failed at /items/0/a~1b~0. Expected number 1, got string "1".');

        // act
        fact('{"items":[{"a/b~":"1"}]}')->matchesJson(['items' => [['a/b~' => 1]]]);
    }

    public function testReportsAnOutOfRangeNumberInsteadOfMatchingInfinities(): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage('JSON number at /n exceeds the numeric range PHP can compare.');

        // act
        fact('{"n":1e400}')->matchesJson('{"n":2e400}');
    }

    #[DataProvider('matchingDataProvider')]
    public function testMatchesJson(string $variable, string|array|object $expected): void
    {
        // act
        fact($variable)->matchesJson($expected);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('notMatchingDataProvider')]
    public function testFailsWhenDifferentOrInvalid(string $variable, string|array|object $expected): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($variable)->matchesJson($expected);
    }

    public static function matchingDataProvider(): array
    {
        return [
            'object key order ignored' => ['{"a":1,"b":2}', '{"b":2,"a":1}'],
            'whitespace ignored'       => ['{"a":  1 }', '{"a":1}'],
            'nested structure'         => ['{"a":{"x":[1,2]}}', '{"a":{"x":[1,2]}}'],
            'number formats' => ['{"a":1}', '{"a":1.0}'],
            'scalar'                   => ['42', '42'],
            'expectation as array'     => ['{"a":1,"b":2}', ['b' => 2, 'a' => 1]],
            'expectation as list'      => ['[1,2]', [1, 2]],
            'expectation as object'    => ['{"a":1}', (object) ['a' => 1]],
        ];
    }

    public static function notMatchingDataProvider(): array
    {
        return [
            'number and string' => ['{"a":1}', '{"a":"1"}'],
            'number and boolean' => ['{"a":1}', '{"a":true}'],
            'empty object and list' => ['{"a":{}}', '{"a":[]}'],
            'integers above double precision' => ['9007199254740993', '9007199254740992.0'],
            'different value'   => ['{"a":1}', '{"a":2}'],
            'array order'       => ['[1,2]', '[2,1]'],
            'invalid actual'    => ['not json', '{}'],
            'invalid expected'  => ['{}', 'not json'],
            'array expectation' => ['{"a":1}', ['a' => 2]],
        ];
    }
}
