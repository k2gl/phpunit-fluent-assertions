<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Tests\PHPStan\Data;

use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use K2gl\PHPUnitFluentAssertions\Tests\PHPStan\Holder;

use function K2gl\PHPUnitFluentAssertions\check;
use function K2gl\PHPUnitFluentAssertions\fact;
use function PHPStan\Testing\assertType;

/** @param array{something: string}|null $context */
function notNullOnVariable(?array $context): void
{
    fact($context)->notNull();
    assertType('array{something: string}', $context);
}

function notNullOnProperty(Holder $holder): void
{
    fact($holder->context)->notNull();
    assertType('array{something: string}', $holder->context);
}

function nullCase(?string $value): void
{
    fact($value)->null();
    assertType('null', $value);
}

function trueCase(bool $flag): void
{
    fact($flag)->true();
    assertType('true', $flag);
}

function notTrueCase(bool $flag): void
{
    fact($flag)->notTrue();
    assertType('false', $flag);
}

function falseCase(bool $flag): void
{
    check($flag)->false();
    assertType('false', $flag);
}

function notFalseCase(bool $flag): void
{
    fact($flag)->notFalse();
    assertType('true', $flag);
}

function instanceOfCase(?DateTimeInterface $date): void
{
    fact($date)->instanceOf(DateTimeImmutable::class);
    assertType('DateTimeImmutable', $date);
}

/** @param DateTime|DateTimeImmutable $date */
function notInstanceOfCase(DateTime|DateTimeImmutable $date): void
{
    fact($date)->notInstanceOf(DateTimeImmutable::class);
    assertType('DateTime', $date);
}

function isCase(mixed $value, string $something): void
{
    fact($value)->is($something);
    assertType('string', $value);
}

function chainedCase(?string $value): void
{
    fact($value)->notNull()->is('expected');
    assertType("'expected'", $value);
}

function isStringCase(mixed $value): void
{
    fact($value)->isString();
    assertType('string', $value);
}

function isIntCase(mixed $value): void
{
    fact($value)->isInt();
    assertType('int', $value);
}

function isFloatCase(mixed $value): void
{
    fact($value)->isFloat();
    assertType('float', $value);
}

function isBoolCase(mixed $value): void
{
    fact($value)->isBool();
    assertType('bool', $value);
}

function isArrayCase(mixed $value): void
{
    fact($value)->isArray();
    assertType('array<mixed, mixed>', $value);
}

function isCallableCase(mixed $value): void
{
    fact($value)->isCallable();
    assertType('callable(): mixed', $value);
}

function isResourceCase(mixed $value): void
{
    fact($value)->isResource();
    assertType('resource', $value);
}

function isJsonCase(mixed $value): void
{
    fact($value)->isJson();
    assertType('string', $value);
}

function matchesJsonCase(mixed $value): void
{
    fact($value)->matchesJson('{}');
    assertType('string', $value);
}

function notMatchesJsonCase(mixed $value): void
{
    fact($value)->notMatchesJson('{}');
    assertType('string', $value);
}

function matchesJsonFileCase(mixed $value): void
{
    fact($value)->matchesJsonFile(__DIR__ . '/fixture.json');
    assertType('string', $value);
}

function containsJsonCase(mixed $value): void
{
    fact($value)->containsJson(['a' => 1]);
    assertType('string', $value);
}

function notContainsJsonCase(mixed $value): void
{
    fact($value)->notContainsJson(['a' => 1]);
    assertType('string', $value);
}

function jsonPathCase(mixed $value): void
{
    fact($value)->jsonPath('a.b', 1);
    assertType('string', $value);
}

function hasJsonPathCase(mixed $value): void
{
    fact($value)->hasJsonPath('a.b');
    assertType('string', $value);
}

function notHasJsonPathCase(mixed $value): void
{
    fact($value)->notHasJsonPath('a.b');
    assertType('string', $value);
}

function isCloseToCase(mixed $value): void
{
    fact($value)->isCloseTo(1.0);
    assertType('float|int', $value);
}

function notCloseToCase(mixed $value): void
{
    fact($value)->notCloseTo(1.0);
    assertType('float|int', $value);
}

function isFiniteCase(mixed $value): void
{
    fact($value)->isFinite();
    assertType('float|int', $value);
}

function isNanCase(mixed $value): void
{
    fact($value)->isNan();
    assertType('float', $value);
}

function isListCase(mixed $value): void
{
    fact($value)->isList();
    assertType('list', $value);
}

function isObjectCase(mixed $value): void
{
    fact($value)->isObject();
    assertType('object', $value);
}

function isIterableCase(mixed $value): void
{
    fact($value)->isIterable();
    assertType('iterable', $value);
}

function isScalarCase(mixed $value): void
{
    fact($value)->isScalar();
    assertType('bool|float|int|string', $value);
}

function isNumericCase(mixed $value): void
{
    fact($value)->isNumeric();
    assertType('float|int|numeric-string', $value);
}

function exactClassCase(mixed $value): void
{
    fact($value)->isExactlyInstanceOf(DateTimeImmutable::class);
    assertType(DateTimeImmutable::class, $value);
}

function timeWindowCase(mixed $value): void
{
    fact($value)->isWithinSecondsOf('2024-01-01T00:00:00Z', seconds: 1);
    assertType(DateTimeInterface::class, $value);
}

function pointerCase(mixed $value): void
{
    fact($value)->jsonPointer('/x', 1);
    assertType('string', $value);
}

function matchesHexCase(mixed $value): void
{
    fact($value)->matchesHex('ff');
    assertType('string', $value);
}

/** Unsupported assertions (equals is loose ==) must NOT narrow. */
function unsupportedDoesNotNarrow(?string $value): void
{
    fact($value)->equals('foo');
    assertType('string|null', $value);
}
