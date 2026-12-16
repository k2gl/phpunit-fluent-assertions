<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\JsonPointer;

use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'jsonPointer')]
final class JsonPointerTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testJsonPointer(mixed $actual, string $pointer, mixed $expected): void
    {
        // act
        fact($actual)->jsonPointer($pointer, $expected);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual, string $pointer, mixed $expected): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->jsonPointer($pointer, $expected);
    }

    public function testReportsTheDifference(): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage('Failed at /meta/snapshot.json. Expected number 5, got string "5".');

        // act
        fact('{"meta":{"snapshot.json":"5"}}')->jsonPointer('/meta/snapshot.json', 5);
    }

    public static function passingCases(): array
    {
        return [
            'literal dot' => ['{"meta":{"snapshot.json":{"version":5}}}', '/meta/snapshot.json/version', 5],
            'escaped slash and tilde' => ['{"a/b~c":[true]}', '/a~1b~0c/0', true],
            'escape order' => ['{"~1":1}', '/~01', 1],
            'empty key' => ['{"":null}', '/', null],
            'document root' => ['{"x":1}', '', ['x' => 1]],
            'scalar root' => ['"a"', '', 'a'],
            'numeric object key' => ['{"01":2}', '/01', 2],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'wrong value type' => ['{"x":"1"}', '/x', 1],
            'missing value' => ['{}', '/x', null],
            'missing leading slash' => ['{"x":1}', 'x', 1],
            'bad escape' => ['{"x~2":1}', '/x~2', 1],
            'stray tilde' => ['{"x~":1}', '/x~', 1],
            'list index with a leading zero' => ['[1]', '/00', 1],
            'index past end' => ['[1]', '/-', 1],
            'fragment representation' => ['{"x":1}', '#/x', 1],
            'invalid JSON' => ['oops', '', null],
        ];
    }
}
