<?php

namespace Leaf;

/**
 * Stand-in for leafs/leaf's Config, which is not installed in this package's
 * test environment. Only what the http module calls on it.
 */
class Config
{
    protected static $context = [];

    public static function set($item, $value = null)
    {
        static::$context[$item] = $value;
    }

    public static function getStatic($item = null)
    {
        return static::$context[$item] ?? null;
    }

    public static function get($item = null)
    {
        $value = static::$context[$item] ?? null;

        return $value instanceof \Closure ? $value(static::$context) : $value;
    }

    public static function singleton($key, $value)
    {
        static::set($key, function ($c) use ($value) {
            static $object;

            return $object ??= $value($c);
        });
    }
}
