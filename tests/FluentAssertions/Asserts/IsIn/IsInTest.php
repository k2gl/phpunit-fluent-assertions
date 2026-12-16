<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsIn;

use ArrayIterator;
use stdClass;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

enum Permission
{
    case Read;
    case Write;
}
#[CoversMethod(className: FluentAssertions::class, methodName: 'isIn')]
final class IsInTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsIn(mixed $actual, iterable $allowed): void
    {
        // act
        fact($actual)->isIn($allowed);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual, iterable $allowed): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isIn($allowed);
    }

    public static function passingCases(): array
    {
        return [
            'integer' => [200, [200, 204]],
            'enum case' => [Permission::Read, [Permission::Read, Permission::Write]],
            'iterator' => [204, new ArrayIterator([200, 204])],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'numeric string' => ['200', [200, 204]],
            'empty list' => [200, []],
            'different object identity' => [new stdClass, [new stdClass]],
        ];
    }
}
