<?php

use App\Enums\UserEnum;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::find(UserEnum::MAIN->value));
});

it('moves between pages from the sidebar', function (string $link, string $path, string $text) {
    // Arrange
    $page = visit('/');

    // Act
    $page->click($link);

    // Assert
    $page->assertSee($text)
        ->assertPathIs($path)
        ->assertNoJavaScriptErrors();
})->with([
    'favourites' => ['Favourites', '/favourites', 'Laravel Developer'],
    'import history' => ['Import history', '/logs', 'Job importer ran successfully'],
    'profile' => ['Profile', '/profile', 'Save changes'],
]);

it('opens the menu on a phone', function () {
    // Arrange
    // Not on()->mobile(): in this plugin version that reopens the page on every call, which closes the menu
    $page = visit('/')->resize(375, 812);

    // Act
    $page->click('[aria-label="Open menu"]')
        ->click('Import history');

    // Assert
    $page->assertSee('Job importer ran successfully')
        ->assertPathIs('/logs');
});
