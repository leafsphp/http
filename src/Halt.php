<?php

declare(strict_types=1);

namespace Leaf\Http;

/**
 * Leaf Halt
 * ---------
 * Ends the current request without ending the process.
 *
 * `response()->exit()` and `response()->redirect()` normally call `exit()`.
 * In a worker (Eien, FrankenPHP worker mode) that would throw away the booted
 * app and force a restart, so they throw this instead and the worker loop
 * catches it once the response is complete.
 *
 * It extends Error so an app's `catch (\Exception $e)` does not swallow it.
 */
class Halt extends \Error
{
    /**
     * Stop handling the current request, from anywhere.
     *
     * In a worker this throws Halt for the worker loop to catch, so the
     * booted app survives. Everywhere else it exits as PHP always has.
     * Send the response first: nothing is output after this call.
     *
     * @param int $status The exit status, used outside worker mode
     * @return never
     */
    public static function now(int $status = 0)
    {
        if (\class_exists('Leaf\Config', false) && \Leaf\Config::getStatic('worker')) {
            throw new static();
        }

        exit($status);
    }
}
