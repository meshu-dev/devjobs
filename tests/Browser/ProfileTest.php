<?php

use App\Enums\UserEnum;
use App\Models\User;

beforeEach(function () {
    $this->user = User::find(UserEnum::MAIN->value);
    $this->actingAs($this->user);
});

it('saves changes to the profile', function () {
    // Arrange
    $page = visit('/profile');

    // Act
    $page->clear('input[wire\:model="name"]')
        ->type('input[wire\:model="name"]', 'New name')
        ->click('button[type="submit"]');

    // Assert
    $page->assertSee('Changes saved')
        ->assertNoJavaScriptErrors();

    expect($this->user->fresh()->name)->toBe('New name');
});

it('shows an error for a name that is too short', function () {
    // Arrange
    $page = visit('/profile');

    // Act
    $page->clear('input[wire\:model="name"]')
        ->type('input[wire\:model="name"]', 'A')
        ->click('button[type="submit"]');

    // Assert
    $page->assertSee('The name field must be at least 2 characters.')
        ->assertDontSee('Changes saved');
});
