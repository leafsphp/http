<?php

use Leaf\Http\Halt;
use Leaf\Http\Response;

if (!class_exists('Leaf\Config')) {
    require __DIR__ . '/fixtures/Config.php';
}

beforeEach(function () {
    \Leaf\Config::set('worker', true);
});

afterEach(function () {
    \Leaf\Config::set('worker', false);
});

test('exit sends the response and throws Halt in a worker instead of ending the process', function () {
    $response = new Response();

    ob_start();

    try {
        $response->exit(['halted' => true], 403);
        $halted = false;
    } catch (Halt $halt) {
        $halted = true;
    }

    $output = ob_get_clean();

    expect($halted)->toBeTrue();
    expect($output)->toBe('{"halted":true}');
});

test('redirect throws Halt in a worker instead of ending the process', function () {
    $response = new Response();

    expect(fn () => $response->redirect('/login'))->toThrow(Halt::class);
});

test('redirect without exit returns normally in a worker', function () {
    $response = new Response();

    $response->redirect('/login', 302, false);

    expect(true)->toBeTrue();
});

test('Halt is not caught by a catch for Exception', function () {
    $response = new Response();
    $caughtAsException = false;

    ob_start();

    try {
        try {
            $response->exit('done', 200);
        } catch (\Exception $e) {
            $caughtAsException = true;
        }
    } catch (Halt $halt) {
        // expected
    }

    ob_end_clean();

    expect($caughtAsException)->toBeFalse();
});

test('Halt::now ends the request from outside the response class', function () {
    expect(fn () => Halt::now())->toThrow(Halt::class);
});
