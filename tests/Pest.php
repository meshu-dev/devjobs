<?php

use Illuminate\Support\Facades\Vite;
use Tests\FeatureTestCase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

uses(FeatureTestCase::class)->in('Feature', 'Browser', '../resources/views');
uses(TestCase::class)->in('Unit');

// Browser tests load the built assets (npm run build), not a Vite dev server that may or may not be running
uses()->beforeEach(fn () => Vite::useHotFile(storage_path('framework/testing/hot')))->in('Browser');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function fixtureAsJson(string $path, bool $associative = true): array
{
    $absolutePath = base_path("tests/Fixtures/{$path}.json");

    if (! file_exists($absolutePath)) {
        throw new InvalidArgumentException("Fixture file missing at: [{$absolutePath}]");
    }

    return json_decode(file_get_contents($absolutePath), $associative);
}
