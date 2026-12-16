<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\Asserts\HasSingleItem;

use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Tests\FluentAssertions\FluentAssertionsTestCase;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use LogicException;

use function K2gl\PHPUnitFluentAssertions\fact;

#[CoversMethod(className: FluentAssertions::class, methodName: 'hasSingleItem')]
final class HasSingleItemTest extends FluentAssertionsTestCase
{
    public function testInspectsTheOnlyItemRegardlessOfItsKey(): void
    {
        // act
        fact(['name' => 'Alice'])->hasSingleItem(inspect: static fn ($value) => fact($value)->is('Alice'));

        // assert
        $this->correctAssertionsExecuted(expected: 2);
    }

    #[DataProvider('wrongCounts')]
    public function testRejectsAnArrayWithTheWrongCount(array $items): void
    {
        // assert
        $this->incorrectAssertionExpected();
        $this->expectExceptionMessage(sprintf('Expected exactly one item, got %d.', count($items)));

        // act
        fact($items)->hasSingleItem(inspect: static fn () => throw new LogicException('Unexpected inspection'));
    }

    public static function wrongCounts(): array
    {
        return [
            'no items' => [[]],
            'two items' => [[1, 2]],
        ];
    }
}
