<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\IsSorted;

use stdClass;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'isSorted')]
final class IsSortedTest extends FluentAssertionsTestCase
{
    #[DataProvider('passingCases')]
    public function testIsSorted(mixed $actual, ?callable $using = null): void
    {
        // act
        fact($actual)->isSorted(using: $using);

        // assert
        $this->correctAssertionExecuted();
    }

    #[DataProvider('failingCases')]
    public function testRejectsMismatches(mixed $actual, ?callable $using = null): void
    {
        // assert
        $this->incorrectAssertionExpected();

        // act
        fact($actual)->isSorted(using: $using);
    }

    public function testReportsTheDifference(): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage('Items at indices 1 and 2 are out of order.');

        // act
        fact([1, 3, 2])->isSorted();
    }

    public static function passingCases(): array
    {
        return [
            'ascending with ties' => [[1, 1, 2]],
            'empty' => [[]],
            'one value' => [[1]],
            'explicit string order' => [['02', '1'], 'strcmp'],
            'descending with custom comparator' => [[3, 2, 1], static fn (int $a, int $b): int => $b <=> $a],
            'ignores array keys' => [['b' => 1, 'a' => 2]],
        ];
    }

    public static function failingCases(): array
    {
        return [
            'inverted numbers' => [[1, 3, 2]],
            'inverted strings' => [['bb', 'aa'], 'strcmp'],
            'not an array' => [new stdClass],
        ];
    }
}
