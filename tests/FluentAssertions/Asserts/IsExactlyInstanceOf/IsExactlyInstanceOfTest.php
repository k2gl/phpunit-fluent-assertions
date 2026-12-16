<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsExactlyInstanceOf;

use Exception;
use RuntimeException;
use Throwable;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

class_alias(RuntimeException::class, RuntimeExceptionAlias::class);
#[CoversMethod(className: FluentAssertions::class, methodName: 'isExactlyInstanceOf')]
final class IsExactlyInstanceOfTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsExactlyInstanceOf(mixed $actual, string $expected): void
    {
        // act
        fact($actual)->isExactlyInstanceOf($expected);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual, string $expected): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isExactlyInstanceOf($expected);
    }

    public static function passingCases(): array
    {
        return [
            'exact class' => [new RuntimeException, RuntimeException::class],
            'case insensitive class name' => [new RuntimeException, 'runtimeexception'],
            'class alias' => [new RuntimeException, RuntimeExceptionAlias::class],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'subclass' => [new RuntimeException, Exception::class],
            'interface' => [new RuntimeException, Throwable::class],
            'class name instead of object' => [RuntimeException::class, RuntimeException::class],
        ];
    }
}
