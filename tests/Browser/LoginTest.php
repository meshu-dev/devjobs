<?php

use App\Enums\UserEnum;
use App\Models\User;

it('redirects a guest to the login page', function () {
    // Arrange & Act
    $page = visit('/');

    // Assert
    $page->assertPathIs('/login')
        ->assertSee('Use the demo account')
        ->assertNoSmoke();
});

it('logs in with valid details', function () {
    // Arrange
    $page = visit('/login');

    // Act
    $page->type('input[type="email"]', config('users.main.email'))
        ->type('input[type="password"]', config('users.main.password'))
        ->click('button[type="submit"]');

    // Assert
    $page->assertSee('You have successfully logged in')
        ->assertSee('Software Engineer')
        ->assertPathIs('/');
});

it('rejects a wrong password', function () {
    // Arrange
    $page = visit('/login');

    // Act
    $page->type('input[type="email"]', config('users.main.email'))
        ->type('input[type="password"]', 'wrong-password')
        ->click('button[type="submit"]');

    // Assert
    $page->assertSee('Login was unsuccessful')
        ->assertPathIs('/login');
});

it('asks for both fields', function () {
    // Arrange
    $page = visit('/login');

    // Act
    $page->click('button[type="submit"]');

    // Assert
    $page->assertSee('The email field is required.')
        ->assertSee('The password field is required.');
});

it('logs in to the demo account', function () {
    // Arrange
    $page = visit('/login');

    // Act
    $page->click('Use the demo account');

    // Assert
    $page->assertSee('Senior PHP Developer')
        ->assertSee('10 jobs')
        ->assertPathIs('/');
});

it('logs out', function () {
    // Arrange
    $this->actingAs(User::find(UserEnum::MAIN->value));
    $page = visit('/');

    // Act
    $page->click('[aria-label="Log out"]');

    // Assert
    $page->assertSee('Use the demo account')
        ->assertPathIs('/login');
});
