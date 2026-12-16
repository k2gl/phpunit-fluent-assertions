<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Traits;

use K2gl\PHPUnitFluentAssertions\FluentAssertions;
use K2gl\PHPUnitFluentAssertions\Reference\RegularExpressionPattern;
use PHPUnit\Framework\Assert;

/**
 * @phpstan-require-extends FluentAssertions
 */
trait StringAssertions
{
    // region Regex Methods

    /**
     * Asserts that the subject contains exactly the bytes described by the hex string.
     * Each byte takes two digits. Hex digits are case-insensitive.
     *
     * Example usage:
     * fact("\x02\x00\xff")->matchesHex('0200ff'); // Passes
     * fact("\x02\x00\xfe")->matchesHex('0200ff'); // Fails at byte 2
     *
     * @param string $expected An even-length string of hexadecimal digits.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function matchesHex(string $expected, string $message = ''): self
    {
        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Expected a string of bytes.');
        }

        if (strlen($expected) % 2 !== 0 || strspn($expected, '0123456789abcdefABCDEF') !== strlen($expected)) {
            Assert::fail($message ?: 'Expected an even-length hexadecimal string.');
        }

        $expected = strtolower($expected);
        $actual = bin2hex($this->variable);

        if ($message === '' && $expected !== $actual) {
            $message = self::describeHexDifference($expected, $actual);
        }

        Assert::assertSame($expected, $actual, $message);

        return $this;
    }

    private static function describeHexDifference(string $expected, string $actual): string
    {
        $limit = min(strlen($expected), strlen($actual));
        $offset = 0;

        while ($offset < $limit && $expected[$offset] === $actual[$offset] && $expected[$offset + 1] === $actual[$offset + 1]) {
            $offset += 2;
        }

        return sprintf(
            'Bytes differ at index %d. Expected %s (%d bytes), got %s (%d bytes).',
            intdiv($offset, 2),
            $offset < strlen($expected) ? '0x' . substr($expected, $offset, 2) : 'end of input',
            intdiv(strlen($expected), 2),
            $offset < strlen($actual) ? '0x' . substr($actual, $offset, 2) : 'end of input',
            intdiv(strlen($actual), 2),
        );
    }

    /**
     * Asserts that a variable matches a given regular expression.
     *
     * This method checks if the string representation of the actual value matches the provided regex pattern.
     *
     * Example usage:
     * fact('abc123')->matchesRegularExpression('/^[a-z]+\d+$/'); // Passes
     * fact('123abc')->matchesRegularExpression('/^[a-z]+\d+$/'); // Fails
     *
     * @param string $pattern The regular expression pattern to match against.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function matchesRegularExpression(string $pattern, string $message = ''): self
    {
        if (strlen($pattern) === 0) {
            Assert::fail('Pattern cannot be an empty string.');
        }

        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not a string.');
        }

        Assert::assertMatchesRegularExpression($pattern, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable does not match a given regular expression.
     *
     * This method checks if the string representation of the actual value does not match the provided regex pattern.
     *
     * Example usage:
     * fact('123abc')->notMatchesRegularExpression('/^[a-z]+\d+$/'); // Passes
     * fact('abc123')->notMatchesRegularExpression('/^[a-z]+\d+$/'); // Fails
     *
     * @param string $pattern The regular expression pattern that should not match.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function notMatchesRegularExpression(string $pattern, string $message = ''): self
    {
        if (strlen($pattern) === 0) {
            Assert::fail('Pattern cannot be an empty string.');
        }

        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not a string.');
        }

        Assert::assertDoesNotMatchRegularExpression($pattern, $this->variable, $message);

        return $this;
    }

    // endregion Regex Methods

    // region Contains Methods

    /**
     * Asserts that a variable contains a string.
     *
     * This method checks if the string representation of the actual value contains the specified substring.
     *
     * Example usage:
     * fact('hello world')->containsString('world'); // Passes
     * fact('hello world')->containsString('foo'); // Fails
     *
     * @param string $string The substring to search for.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function containsString(string $string, string $message = ''): self
    {
        if (strlen($string) === 0) {
            Assert::fail('String cannot be an empty.');
        }

        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not a string.');
        }

        Assert::assertStringContainsString($string, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable does not contain a string.
     *
     * This method checks if the string representation of the actual value does not contain the specified substring.
     *
     * Example usage:
     * fact('hello world')->notContainsString('foo'); // Passes
     * fact('hello world')->notContainsString('world'); // Fails
     *
     * @param string $string The substring that should not be present.
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function notContainsString(string $string, string $message = ''): self
    {
        if (strlen($string) === 0) {
            Assert::fail('String cannot be an empty.');
        }

        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not a string.');
        }

        Assert::assertStringNotContainsString($string, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable contains a string, ignoring case.
     *
     * This method checks if the string representation of the actual value contains the specified substring, case-insensitively.
     *
     * Example usage:
     * fact('Hello World')->containsStringIgnoringCase('world'); // Passes
     * fact('Hello World')->containsStringIgnoringCase('foo'); // Fails
     *
     * @param string $string The substring to search for (case-insensitive).
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function containsStringIgnoringCase(string $string, string $message = ''): self
    {
        if (strlen($string) === 0) {
            Assert::fail('String cannot be an empty.');
        }

        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not a string.');
        }

        Assert::assertStringContainsStringIgnoringCase($string, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a variable does not contain a string, ignoring case.
     *
     * This method checks if the string representation of the actual value does not contain the specified substring, case-insensitively.
     *
     * Example usage:
     * fact('Hello World')->notContainsStringIgnoringCase('foo'); // Passes
     * fact('Hello World')->notContainsStringIgnoringCase('world'); // Fails
     *
     * @param string $string The substring that should not be present (case-insensitive).
     * @param string $message Optional custom error message.
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function notContainsStringIgnoringCase(string $string, string $message = ''): self
    {
        if (strlen($string) === 0) {
            Assert::fail('String cannot be an empty.');
        }

        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not a string.');
        }

        Assert::assertStringNotContainsStringIgnoringCase(
            $string,
            $this->variable,
            $message
        );

        return $this;
    }

    // endregion Contains Methods

    // region Prefix/Suffix Methods

    /**
     * Asserts that a string starts with a given prefix.
     *
     * This method checks if the actual string starts with the specified prefix.
     *
     * Example usage:
     * fact('hello world')->startsWith('hello'); // Passes
     * fact('world hello')->startsWith('hello'); // Fails
     *
     * @param string $prefix The prefix to check for (must not be empty).
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function startsWith(string $prefix, string $message = ''): self
    {
        if (strlen($prefix) === 0) {
            Assert::fail('Prefix cannot be an empty string.');
        }

        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not a string.');
        }

        /** @var non-empty-string $prefix */
        Assert::assertStringStartsWith($prefix, $this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a string ends with a given suffix.
     *
     * This method checks if the actual string ends with the specified suffix.
     *
     * Example usage:
     * fact('file.txt')->endsWith('.txt'); // Passes
     * fact('txt.file')->endsWith('.txt'); // Fails
     *
     * @param string $suffix The suffix to check for (must not be empty).
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function endsWith(string $suffix, string $message = ''): self
    {
        if (strlen($suffix) === 0) {
            Assert::fail('Suffix cannot be an empty string.');
        }

        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not a string.');
        }

        /** @var non-empty-string $suffix */
        Assert::assertStringEndsWith($suffix, $this->variable, $message);

        return $this;
    }

    // endregion Prefix/Suffix Methods

    // region Length Methods

    /**
     * Asserts that a string has a specific length.
     *
     * This method checks if the length of the actual string equals the expected length.
     *
     * Example usage:
     * fact('abc')->hasLength(3); // Passes
     * fact('abcd')->hasLength(3); // Fails
     *
     * @param int $length The expected length.
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function hasLength(int $length, string $message = ''): self
    {
        if (! is_string($this->variable)) {
            Assert::fail($message ?: 'Variable is not a string.');
        }

        Assert::assertEquals($length, strlen($this->variable), $message);

        return $this;
    }

    /**
     * Asserts that a string is empty.
     *
     * This method checks if the actual value is an empty string.
     *
     * Example usage:
     * fact('')->isEmptyString(); // Passes
     * fact('hello')->isEmptyString(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isEmptyString(string $message = ''): self
    {
        Assert::assertEmpty($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a string is not empty.
     *
     * This method checks if the actual value is not an empty string.
     *
     * Example usage:
     * fact('hello')->isNotEmptyString(); // Passes
     * fact('')->isNotEmptyString(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isNotEmptyString(string $message = ''): self
    {
        Assert::assertNotEmpty($this->variable, $message);

        return $this;
    }

    /**
     * Asserts that a string is a valid email address.
     *
     * This method checks if the actual string is a valid email format.
     *
     * Example usage:
     * fact('user@example.com')->isValidEmail(); // Passes
     * fact('invalid-email')->isValidEmail(); // Fails
     *
     * @param string $message Optional custom error message.
     *
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isValidEmail(string $message = ''): self
    {
        Assert::assertTrue(filter_var($this->variable, FILTER_VALIDATE_EMAIL) !== false, $message ?: 'String is not a valid email address.');

        return $this;
    }



    /**
     * Asserts that a variable is a valid ULID.
     *
     * This method checks if the actual value matches the ULID (Universally Unique Lexicographically Sortable Identifier) format.
     *
     * @see https://github.com/ulid/spec
     *
     * Example usage:
     * fact('01ARZ3NDEKTSV4RRFFQ69G5FAV')->ulid(); // Passes (if valid ULID)
     * fact('invalid-ulid')->ulid(); // Fails
     *
     * @return self  Enables fluent chaining of assertion methods.
     */
    public function ulid(): self
    {
        return $this->matchesRegularExpression(RegularExpressionPattern::ULID);
    }

    // endregion Length Methods
}
