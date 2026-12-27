<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Traits;

use ArrayAccess;
use Countable;
use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Support\ArrayValue;
use K2gl\PHPUnitFluentAssertions\Support\SubsetMatcher;
use PHPUnit\Framework\Assert;

/**
 * @phpstan-require-extends FluentAssertions
 */
trait ArrayAssertions
{
    /**
     * Asserts the number of elements of an array, Countable or Traversable.
     *
     * This method checks if the actual value has the expected number of elements.
     *
     * Example usage:
     * fact([1, 2, 3])->count(3); // Passes
     * fact([1, 2])->count(3); // Fails
     *
     * @param int $expectedCount The expected number of elements.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function count(int $expectedCount, string $message = ''): self
    {
        if (! is_iterable($this->variable) && ! $this->variable instanceof Countable) {
            Assert::fail($message ?: 'Variable is not countable.');
        }

        Assert::assertCount($expectedCount, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that the array values are sorted in iteration order.
     * Adjacent values may compare equal. A custom comparator follows the
     * same convention as usort(), with a positive result for an inverted pair.
     *
     * Example usage:
     * fact([1, 1, 2])->isSorted(); // Passes
     * fact(['bb', 'aa'])->isSorted(using: 'strcmp'); // Fails
     *
     * @param callable|null $using Comparator for two values. Defaults to PHP's spaceship operator.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isSorted(?callable $using = null, string $message = ''): self
    {
        if (! is_array($this->variable)) {
            Assert::fail($message ?: 'Variable is not an array.');
        }

        $compare = $using ?? static fn (mixed $left, mixed $right): int => $left <=> $right;
        $values = array_values($this->variable);
        $inversion = null;

        for ($index = 1, $count = count($values); $index < $count; $index++) {
            if ($compare($values[$index - 1], $values[$index]) > 0) {
                $inversion = $index;

                break;
            }
        }

        Assert::assertNull($inversion, $message ?: ($inversion === null ? '' : sprintf(
            'Items at indices %d and %d are out of order. Left: %s. Right: %s.',
            $inversion - 1,
            $inversion,
            var_export($values[$inversion - 1], true),
            var_export($values[$inversion], true),
        )));

        return $this;
    }

    /**
     * Asserts that the array has exactly the expected values in any order.
     * Top-level keys and order are ignored. Each value is compared with PHP identity,
     * including the keys and order of nested arrays. Duplicate counts matter.
     *
     * Example usage:
     * fact(['write', 'read'])->containsExactlyInAnyOrder(['read', 'write']); // Passes
     * fact([1, '2'])->containsExactlyInAnyOrder([1, 2]); // Fails
     *
     * @param array<mixed> $expected Expected values, including repeats.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function containsExactlyInAnyOrder(array $expected, string $message = ''): self
    {
        if (! is_array($this->variable)) {
            Assert::fail($message ?: 'Variable is not an array.');
        }

        $remaining = $this->variable;

        if ($message !== '' && count($expected) !== count($remaining)) {
            Assert::fail($message);
        }

        $missing = null;

        foreach ($expected as $key => $value) {
            $index = array_search($value, $remaining, strict: true);

            if ($index === false) {
                if ($message !== '') {
                    Assert::fail($message);
                }

                $missing ??= $key;

                continue;
            }

            unset($remaining[$index]);
        }

        if ($missing !== null || $remaining !== []) {
            $details = [sprintf('Expected %d items, got %d.', count($expected), count($this->variable))];

            if ($missing !== null) {
                $details[] = sprintf('Missing %s at expected key %s.', ArrayValue::describe($expected[$missing]), ArrayValue::describe($missing));
            }

            $extra = array_key_first($remaining);

            if ($extra !== null) {
                $details[] = sprintf('Unexpected %s at actual key %s.', ArrayValue::describe($remaining[$extra]), ArrayValue::describe($extra));
            }

            Assert::fail(implode(' ', $details));
        }

        Assert::assertCount(0, $remaining, $message);

        return $this;
    }

    /**
     * Asserts that the array has exactly one value and optionally inspects it.
     * The callback receives the value regardless of its key.
     *
     * Example usage:
     * fact(['id' => 42])->hasSingleItem(inspect: fn ($value) => fact($value)->is(42));
     *
     * @param callable|null $inspect Assertions to run on the item.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function hasSingleItem(?callable $inspect = null, string $message = ''): self
    {
        $items = $this->variable;

        if (! is_array($items)) {
            Assert::fail($message ?: 'Variable is not an array.');
        }

        Assert::assertCount(1, $items, $message ?: sprintf('Expected exactly one item, got %d.', count($items)));

        if ($inspect !== null) {
            $inspect(reset($items));
        }

        return $this;
    }

    /**
     * Asserts that extracting a value from each item gives the expected sequence.
     * Array keys are ignored. Mapped values are compared strictly in iteration order.
     *
     * Example usage:
     * fact([['id' => 1], ['id' => 2]])->mapsTo([1, 2], by: fn (array $row) => $row['id']);
     *
     * @param array<mixed> $expected Expected sequence of extracted values, as a list.
     * @param callable $by Extracts the value from one item.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function mapsTo(array $expected, callable $by, string $message = ''): self
    {
        if (! is_array($this->variable)) {
            Assert::fail($message ?: 'Variable is not an array.');
        }

        if (! array_is_list($expected)) {
            Assert::fail($message ?: 'The expected sequence must be a list.');
        }

        if (count($expected) !== count($this->variable)) {
            Assert::fail($message ?: sprintf('Expected %d items to map, got %d.', count($expected), count($this->variable)));
        }

        $mapped = array_map($by, array_values($this->variable));

        if ($message === '') {
            $index = array_find_key($mapped, static fn (mixed $value, int $index): bool => $expected[$index] !== $value);

            if ($index !== null) {
                $message = sprintf('Mapped value at index %d differs.', $index);

                if (! array_is_list($this->variable)) {
                    $message .= sprintf(' Source key %s.', ArrayValue::describe(array_keys($this->variable)[$index]));
                }
            }
        }

        Assert::assertSame($expected, $mapped, $message);

        return $this;
    }

    /**
     * Asserts that the number of elements is not equal to the expected count.
     *
     * This method checks if the actual value does not have the specified number of elements.
     *
     * Example usage:
     * fact([1, 2])->notCount(3); // Passes
     * fact([1, 2, 3])->notCount(3); // Fails
     *
     * @param int $elementsCount The number of elements that should not match.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function notCount(int $elementsCount, string $message = ''): self
    {
        if (! is_iterable($this->variable) && ! $this->variable instanceof Countable) {
            Assert::fail($message ?: 'Variable is not countable.');
        }

        Assert::assertNotCount($elementsCount, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that the array contains another associative array.
     *
     * The keys named in the expectation must be present with a matching value; unnamed keys
     * are ignored. Inside a list the expectation is matched by membership, so an expected
     * element may sit at any position, and two expectations never claim the same element.
     *
     * Example usage:
     * fact(['a' => ['b' => 'c']])->arrayContainsAssociativeArray(['a' => ['b' => 'c']]); // Passes
     * fact(['tags' => ['a', 'b']])->arrayContainsAssociativeArray(['tags' => ['b']]); // Passes
     * fact(['a' => ['b' => 'd']])->arrayContainsAssociativeArray(['a' => ['b' => 'c']]); // Fails
     * fact(['id' => 1])->arrayContainsAssociativeArray(['parent' => null]); // Fails — no such key
     *
     * @param array<array-key, mixed> $values The associative array that should be contained within the actual array.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function arrayContainsAssociativeArray(array $values): self
    {
        if (! is_array($this->variable)) {
            Assert::fail('Variable is not an array.');
        }

        $difference = SubsetMatcher::difference($this->variable, $values);
        Assert::assertTrue($difference === null, $difference ?? '');

        return $this;
    }

    /**
     * Asserts that the variable has a specific key.
     *
     * This method checks if the actual array has the specified key.
     *
     * Example usage:
     * fact(['a' => 1])->arrayHasKey('a'); // Passes
     * fact(['a' => 1])->arrayHasKey('b'); // Fails
     *
     * @param int|string $key The key to check for existence.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function arrayHasKey(int|string $key, string $message = ''): self
    {
        if (! is_array($this->variable) && ! $this->variable instanceof ArrayAccess) {
            Assert::fail($message ?: 'Variable is not an array or ArrayAccess.');
        }

        Assert::assertArrayHasKey($key, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that the variable does not have a specific key.
     *
     * This method checks if the actual array does not have the specified key.
     *
     * Example usage:
     * fact(['a' => 1])->arrayNotHasKey('b'); // Passes
     * fact(['a' => 1])->arrayNotHasKey('a'); // Fails
     *
     * @param int|string $key The key that should not exist.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function arrayNotHasKey(int|string $key, string $message = ''): self
    {
        if (! is_array($this->variable) && ! $this->variable instanceof ArrayAccess) {
            Assert::fail($message ?: 'Variable is not an array or ArrayAccess.');
        }

        Assert::assertArrayNotHasKey($key, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that an array contains a specific value.
     *
     * This method checks if the actual array contains the specified value.
     *
     * Example usage:
     * fact([1, 2, 3])->contains(2); // Passes
     * fact([1, 2])->contains(3); // Fails
     *
     * @param mixed $value The value to check for.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function contains(mixed $value, string $message = ''): self
    {
        if (! is_iterable($this->variable)) {
            Assert::fail($message ?: 'Variable is not iterable.');
        }

        Assert::assertContains($value, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that an array does not contain a specific value.
     *
     * This method checks if the actual array does not contain the specified value.
     *
     * Example usage:
     * fact([1, 2])->doesNotContain(3); // Passes
     * fact([1, 2, 3])->doesNotContain(3); // Fails
     *
     * @param mixed $value The value that should not be present.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function doesNotContain(mixed $value, string $message = ''): self
    {
        if (! is_iterable($this->variable)) {
            Assert::fail($message ?: 'Variable is not iterable.');
        }

        Assert::assertNotContains($value, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that an array has a specific size.
     *
     * This method checks if the number of elements in the actual array equals the expected size.
     *
     * Example usage:
     * fact([1, 2])->hasSize(2); // Passes
     * fact([1, 2, 3])->hasSize(2); // Fails
     *
     * @param int $size The expected size.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function hasSize(int $size, string $message = ''): self
    {
        if (! is_iterable($this->variable) && ! $this->variable instanceof Countable) {
            Assert::fail($message ?: 'Variable is not countable.');
        }

        Assert::assertCount($size, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that an array is empty.
     *
     * This method checks if the actual value is an empty array.
     *
     * Example usage:
     * fact([])->isEmptyArray(); // Passes
     * fact([1, 2])->isEmptyArray(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isEmptyArray(string $message = ''): self
    {
        if (! is_iterable($this->variable) && ! $this->variable instanceof Countable) {
            Assert::fail($message ?: 'Variable is not countable.');
        }

        Assert::assertCount(0, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that an array is not empty.
     *
     * This method checks if the actual value is not an empty array.
     *
     * Example usage:
     * fact([1, 2])->isNotEmptyArray(); // Passes
     * fact([])->isNotEmptyArray(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isNotEmptyArray(string $message = ''): self
    {
        if (! is_iterable($this->variable) && ! $this->variable instanceof Countable) {
            Assert::fail($message ?: 'Variable is not countable.');
        }

        Assert::assertNotCount(0, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that every element in the array satisfies the given callback.
     *
     * This method checks if all elements pass the condition defined by the callback.
     * The callback receives the value and optionally the key.
     *
     * Example usage:
     * fact([2, 4, 6])->every(fn($v) => $v % 2 === 0); // Passes
     * fact([1, 2, 3])->every(fn($v) => $v > 5); // Fails
     *
     * @param callable $callback The function to test each element (receives value and key).
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function every(callable $callback, string $message = ''): self
    {
        $array = $this->variable;

        if (! is_array($array)) {
            Assert::fail($message ?: 'Variable is not an array.');
        }

        if ($array === []) {
            Assert::fail($message ?: 'Array is empty, cannot evaluate condition on elements.');
        }

        $satisfied = true;

        foreach ($array as $key => $value) {
            if (! $callback($value, $key)) {
                $satisfied = false;

                break;
            }
        }

        Assert::assertTrue($satisfied, $message ?: 'Not all elements satisfy the condition.');

        return $this;
    }

    /**
     * Asserts that at least one element in the array satisfies the given callback.
     *
     * This method checks if any element passes the condition defined by the callback.
     * The callback receives the value and optionally the key.
     *
     * Example usage:
     * fact([1, 2, 3])->some(fn($v) => $v > 2); // Passes
     * fact([1, 2, 3])->some(fn($v) => $v > 10); // Fails
     *
     * @param callable $callback The function to test each element (receives value and key).
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function some(callable $callback, string $message = ''): self
    {
        $array = $this->variable;

        if (! is_array($array)) {
            Assert::fail($message ?: 'Variable is not an array.');
        }

        if ($array === []) {
            Assert::fail($message ?: 'Array is empty, cannot evaluate condition on elements.');
        }

        $satisfied = false;

        foreach ($array as $key => $value) {
            if ($callback($value, $key)) {
                $satisfied = true;

                break;
            }
        }

        Assert::assertTrue($satisfied, $message ?: 'No elements satisfy the condition.');

        return $this;
    }

    /**
     * Asserts that no elements in the array satisfy the given callback.
     *
     * This method checks if none of the elements pass the condition defined by the callback.
     * The callback receives the value and optionally the key.
     *
     * Example usage:
     * fact([1, 2, 3])->none(fn($v) => $v > 10); // Passes
     * fact([1, 2, 3])->none(fn($v) => $v > 2); // Fails
     *
     * @param callable $callback The function to test each element (receives value and key).
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function none(callable $callback, string $message = ''): self
    {
        $array = $this->variable;

        if (! is_array($array)) {
            Assert::fail($message ?: 'Variable is not an array.');
        }

        if ($array === []) {
            Assert::fail($message ?: 'Array is empty, cannot evaluate condition on elements.');
        }

        $satisfied = true;

        foreach ($array as $key => $value) {
            if ($callback($value, $key)) {
                $satisfied = false;

                break;
            }
        }

        Assert::assertTrue($satisfied, $message ?: 'At least one element satisfies the condition.');

        return $this;
    }
}
