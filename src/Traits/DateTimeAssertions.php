<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Traits;

use DateTimeImmutable;
use DateTimeInterface;
use PHPUnit\Framework\Assert;

/**
 * @phpstan-require-extends \K2gl\PHPUnitFluentAssertions\FluentAssertions
 */
trait DateTimeAssertions
{
    /**
     * Asserts that the subject (a DateTimeInterface) is strictly before the
     * expected moment. A string expectation is parsed as a DateTimeImmutable.
     *
     * Example usage:
     * fact(new DateTimeImmutable('2024-01-01'))->isBefore('2024-12-31');
     */
    public function isBefore(DateTimeInterface|string $expected, string $message = ''): self
    {
        Assert::assertLessThan($this->toDateTime($expected), $this->subjectDateTime(), $message);

        return $this;
    }

    /**
     * Asserts that the subject (a DateTimeInterface) is strictly after the
     * expected moment. A string expectation is parsed as a DateTimeImmutable.
     */
    public function isAfter(DateTimeInterface|string $expected, string $message = ''): self
    {
        Assert::assertGreaterThan($this->toDateTime($expected), $this->subjectDateTime(), $message);

        return $this;
    }

    /**
     * Asserts that the subject falls on the same calendar date (Y-m-d) as the
     * expected moment, ignoring the time of day.
     */
    public function isSameDate(DateTimeInterface|string $expected, string $message = ''): self
    {
        Assert::assertSame(
            $this->toDateTime($expected)->format('Y-m-d'),
            $this->subjectDateTime()->format('Y-m-d'),
            $message,
        );

        return $this;
    }

    /**
     * Asserts that the subject is at the same instant, to microsecond precision.
     * The dates may have different time zones or mutability.
     *
     * Example usage:
     * fact(new DateTimeImmutable('2024-01-01T01:00:00+01:00'))->isAtSameInstantAs('2024-01-01T00:00:00Z');
     *
     * @param DateTimeInterface|string $expected The expected instant.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isAtSameInstantAs(DateTimeInterface|string $expected, string $message = ''): self
    {
        Assert::assertEquals($this->toDateTime($expected), $this->subjectDateTime($message), $message);

        return $this;
    }

    /**
     * Asserts that the subject is at or before the given instant.
     *
     * Example usage:
     * fact(new DateTimeImmutable('2024-01-01T00:00:00Z'))->isBeforeOrEqual('2024-01-01T01:00:00+01:00');
     *
     * @param DateTimeInterface|string $expected The inclusive upper bound.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isBeforeOrEqual(DateTimeInterface|string $expected, string $message = ''): self
    {
        Assert::assertLessThanOrEqual($this->toDateTime($expected), $this->subjectDateTime($message), $message);

        return $this;
    }

    /**
     * Asserts that the subject is at or after the given instant.
     *
     * Example usage:
     * fact(new DateTimeImmutable('2024-01-01T00:00:00Z'))->isAfterOrEqual('2024-01-01T01:00:00+01:00');
     *
     * @param DateTimeInterface|string $expected The inclusive lower bound.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isAfterOrEqual(DateTimeInterface|string $expected, string $message = ''): self
    {
        Assert::assertGreaterThanOrEqual($this->toDateTime($expected), $this->subjectDateTime($message), $message);

        return $this;
    }

    /**
     * Asserts that the absolute difference is at most the given number of seconds.
     * The tolerance is inclusive and may use fractional seconds.
     *
     * Example usage:
     * fact(new DateTimeImmutable('2024-01-01T00:00:00.001Z'))->isWithinSecondsOf('2024-01-01T00:00:00Z', seconds: 0.001);
     *
     * @param DateTimeInterface|string $expected The reference instant.
     * @param int|float $seconds A finite, non-negative tolerance in seconds.
     * @param string $message Optional custom error message.
     * @return self Enables fluent chaining of assertion methods.
     */
    public function isWithinSecondsOf(DateTimeInterface|string $expected, int|float $seconds, string $message = ''): self
    {
        if (! is_finite($seconds) || $seconds < 0) {
            Assert::fail($message ?: 'The time tolerance must be finite and non-negative.');
        }

        $actual = $this->subjectDateTime($message);
        $reference = $this->toDateTime($expected);
        [$earlier, $later] = $actual < $reference ? [$actual, $reference] : [$reference, $actual];
        $wholeSeconds = $later->getTimestamp() - $earlier->getTimestamp();
        $microseconds = (int) $later->format('u') - (int) $earlier->format('u');

        if ($microseconds < 0) {
            $wholeSeconds--;
            $microseconds += 1_000_000;
        }

        if ($microseconds === 0) {
            $withinTolerance = $wholeSeconds <= $seconds;
            $elapsed = (string) $wholeSeconds;
        } else {
            // A whole-second tolerance must still reject a difference one microsecond over it.
            $withinTolerance = is_int($seconds) || floor($seconds) === $seconds
                ? $wholeSeconds < $seconds
                : $wholeSeconds + $microseconds / 1_000_000 <= $seconds;
            $elapsed = rtrim(sprintf('%s.%06d', $wholeSeconds, $microseconds), '0');
        }

        Assert::assertTrue(
            $withinTolerance,
            $message ?: sprintf('Expected a time difference of at most %s seconds, got %s seconds.', $seconds, $elapsed),
        );

        return $this;
    }

    private function assertDateTimeBetween(DateTimeInterface $actual, DateTimeInterface|string $min, DateTimeInterface|string $max, string $message): void
    {
        $start = $this->toDateTime($min);
        $end = $this->toDateTime($max);

        if ($start > $end) {
            Assert::fail($message ?: 'The minimum date must be at or before the maximum date.');
        }

        $format = 'Y-m-d\TH:i:s.uP';
        Assert::assertTrue(
            $actual >= $start && $actual <= $end,
            $message ?: sprintf(
                'Expected %s to be between %s and %s, inclusive.',
                $actual->format($format),
                $start->format($format),
                $end->format($format),
            ),
        );
    }

    private function subjectDateTime(string $message = ''): DateTimeInterface
    {
        $subject = $this->variable;

        if (! $subject instanceof DateTimeInterface) {
            Assert::fail($message ?: 'This assertion expects the subject to be a DateTimeInterface.');
        }

        return $subject;
    }

    private function toDateTime(DateTimeInterface|string $value): DateTimeInterface
    {
        return is_string($value) ? new DateTimeImmutable($value) : $value;
    }
}
