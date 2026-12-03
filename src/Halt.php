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
}
