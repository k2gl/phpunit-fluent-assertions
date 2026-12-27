<?php

declare(strict_types=1);

namespace K2gl\PHPUnitFluentAssertions\Support;

/** @internal */
final class ArrayValue
{
    /** Keep failure messages short and avoid dumping unrelated object properties. */
    public static function describe(mixed $value): string
    {
        if (is_array($value)) {
            $key = array_key_first($value);

            if ($key === null) {
                return '[]';
            }

            $first = $value[$key];
            $preview = is_array($first) ? 'array' : self::describe($first);

            return sprintf('[%s => %s%s]', self::describe($key), $preview, count($value) > 1 ? ', …' : '');
        }

        if (is_object($value)) {
            return sprintf('%s#%d', get_debug_type($value), spl_object_id($value));
        }

        if (is_resource($value)) {
            return sprintf('%s#%d', get_debug_type($value), get_resource_id($value));
        }

        if (is_string($value) && strlen($value) > 100) {
            return var_export(mb_strcut($value, 0, 100, 'UTF-8'), true) . '…';
        }

        return var_export($value, true);
    }
}
