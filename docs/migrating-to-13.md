# Migrating to version 13

Version 13 requires PHP 8.4.1 or later and PHPUnit 13. Upgrade the development
dependency with Composer.

```sh
composer require --dev k2gl/phpunit-fluent-assertions:^13.0
```

## JSON expectations

JSON comparisons now distinguish strings, numbers, booleans, objects and arrays.
Object member order is ignored, array order matters, and numbers compare by value.

```php
use function K2gl\PHPUnitFluentAssertions\fact;

fact('{"count":1}')->matchesJson(['count' => 1.0]);
fact('{"count":"1"}')->matchesJson(['count' => '1']);
fact('{"details":{}}')->jsonPath('details', (object) []);
```

Adjust expectations that previously relied on PHP's loose comparison. For JSON
object subsets, an empty object is written as `'{}'` or `(object) []`.
Use `jsonPointer()` to select keys containing dots or slashes.

## Collection assertions

Use `containsExactlyInAnyOrder()` when order is immaterial and duplicate counts
matter. Use `mapsTo()` to compare values extracted from a collection.

```php
fact([2, 1, 2])->containsExactlyInAnyOrder([1, 2, 2]);
fact([['id' => 1], ['id' => 2]])->mapsTo([1, 2], fn (array $row) => $row['id']);
```

See the [changelog](../CHANGELOG.md) for all version 13 changes and the
[README](../README.md) for examples of each assertion.
