<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Traits;

use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use PHPUnit\Framework\Assert;
use ReflectionClass;

/**
 * @phpstan-require-extends FluentAssertions
 */
trait TypeCheckingAssertions
{
    /**
     * Asserts that a variable is an instance of a given type.
     *
     * This method checks if the actual value is an instance of the specified class or implements the interface.
     *
     * Example usage:
     * fact(new stdClass())->instanceOf(stdClass::class); // Passes
     * fact(new stdClass())->instanceOf(Exception::class); // Fails
     *
     * @param class-string $expected The class or interface name.
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function instanceOf(string $expected, string $message = ''): self
    {
        Assert::assertInstanceOf($expected, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that the subject has the given concrete class.
     * Subclasses fail this assertion even when they pass instanceOf().
     *
     * Example usage:
     * fact(new RuntimeException())->isExactlyInstanceOf(RuntimeException::class);
     * fact(new RuntimeException())->isExactlyInstanceOf(Exception::class); // Fails
     *
     * @param class-string $expected The exact class.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isExactlyInstanceOf(string $expected, string $message = ''): self
    {
        $actual = is_object($this->variable) ? $this->variable::class : null;
        $canonical = class_exists($expected) ? (new ReflectionClass($expected))->getName() : $expected;
        Assert::assertSame($canonical, $actual, $message ?: sprintf(
            'Expected an object of exact class %s, got %s.',
            $canonical,
            get_debug_type($this->variable),
        ));

        return $this;
    }

    /**
     * Asserts that a variable is not an instance of a given type.
     *
     * This method checks if the actual value is not an instance of the specified class and does not implement the interface.
     *
     * Example usage:
     * fact(new stdClass())->notInstanceOf(Exception::class); // Passes
     * fact(new stdClass())->notInstanceOf(stdClass::class); // Fails
     *
     * @param class-string $expected The class or interface name that should not match.
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function notInstanceOf(string $expected, string $message = ''): self
    {
        Assert::assertNotInstanceOf($expected, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that the subject is a list with consecutive integer keys starting at zero.
     *
     * Example usage:
     * fact(['a', 'b'])->isList(); // Passes
     * fact([1 => 'a'])->isList(); // Fails
     *
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isList(string $message = ''): self
    {
        Assert::assertIsList($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that the subject is an object.
     *
     * Example usage:
     * fact(new stdClass())->isObject(); // Passes
     * fact([])->isObject(); // Fails
     *
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isObject(string $message = ''): self
    {
        Assert::assertIsObject($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that the subject is an array or a Traversable object.
     *
     * Example usage:
     * fact(new ArrayIterator([1]))->isIterable(); // Passes
     * fact(new stdClass())->isIterable(); // Fails
     *
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isIterable(string $message = ''): self
    {
        Assert::assertIsIterable($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that the subject is a boolean, integer, float or string.
     *
     * Example usage:
     * fact(false)->isScalar(); // Passes
     * fact(null)->isScalar(); // Fails
     *
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isScalar(string $message = ''): self
    {
        Assert::assertIsScalar($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that the subject is a number or a PHP numeric string.
     *
     * Example usage:
     * fact('42')->isNumeric(); // Passes
     * fact('42 kg')->isNumeric(); // Fails
     *
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isNumeric(string $message = ''): self
    {
        Assert::assertIsNumeric($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable is of type int.
     *
     * This method checks if the actual value is an integer.
     *
     * Example usage:
     * fact(42)->isInt(); // Passes
     * fact('42')->isInt(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function isInt(string $message = ''): self
    {
        Assert::assertIsInt($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable is of type string.
     *
     * This method checks if the actual value is a string.
     *
     * Example usage:
     * fact('text')->isString(); // Passes
     * fact(42)->isString(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function isString(string $message = ''): self
    {
        Assert::assertIsString($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that an object has a specific property.
     *
     * This method checks if the actual object has the specified property.
     *
     * Example usage:
     * fact((object)['name' => 'John'])->hasProperty('name'); // Passes
     * fact((object)['name' => 'John'])->hasProperty('age'); // Fails
     *
     * @param string $property The property name.
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function hasProperty(string $property, string $message = ''): self
    {
        if (! is_object($this->variable)) {
            Assert::fail($message ?: 'Variable is not an object.');
        }

        Assert::assertObjectHasProperty($property, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that an object does not have a specific property.
     *
     * This method checks that the actual object lacks the specified property.
     *
     * Example usage:
     * fact((object)['name' => 'John'])->notHasProperty('age'); // Passes
     * fact((object)['name' => 'John'])->notHasProperty('name'); // Fails
     *
     * @param string $property The property name.
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function notHasProperty(string $property, string $message = ''): self
    {
        if (! is_object($this->variable)) {
            Assert::fail($message ?: 'Variable is not an object.');
        }

        Assert::assertObjectNotHasProperty($property, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that an object has a specific method.
     *
     * This method checks if the actual object has the specified method.
     *
     * Example usage:
     * fact(new stdClass())->hasMethod('__construct'); // Passes
     * fact(new stdClass())->hasMethod('nonExistentMethod'); // Fails
     *
     * @param string $method The method name.
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function hasMethod(string $method, string $message = ''): self
    {
        if (! is_object($this->variable) && ! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not an object or a class name.');
        }

        Assert::assertTrue(method_exists($this->variable, $method), $message ?: "Object does not have method '$method'.");

        return $this;
    }

    /**
     * Asserts that a variable is of type float.
     *
     * This method checks if the actual value is a floating-point number.
     *
     * Example usage:
     * fact(3.14)->isFloat(); // Passes
     * fact(42)->isFloat(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isFloat(string $message = ''): self
    {
        Assert::assertIsFloat($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable is of type bool.
     *
     * This method checks if the actual value is a boolean.
     *
     * Example usage:
     * fact(true)->isBool(); // Passes
     * fact(1)->isBool(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isBool(string $message = ''): self
    {
        Assert::assertIsBool($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable is of type array.
     *
     * This method checks if the actual value is an array.
     *
     * Example usage:
     * fact([1, 2])->isArray(); // Passes
     * fact('not array')->isArray(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isArray(string $message = ''): self
    {
        Assert::assertIsArray($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable is of type resource.
     *
     * This method checks if the actual value is a resource.
     *
     * Example usage:
     * fact(fopen('file.txt', 'r'))->isResource(); // Passes
     * fact('string')->isResource(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isResource(string $message = ''): self
    {
        Assert::assertIsResource($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable is callable.
     *
     * This method checks if the actual value is callable (function, method, closure).
     *
     * Example usage:
     * fact('strlen')->isCallable(); // Passes
     * fact(123)->isCallable(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isCallable(string $message = ''): self
    {
        Assert::assertIsCallable($this->variable, $message);

        return $this;
    }
}
