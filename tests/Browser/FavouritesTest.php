<?php

use App\Enums\UserEnum;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::find(UserEnum::MAIN->value));
});

it('lists only favourite jobs', function () {
    // Arrange & Act
    $page = visit('/favourites');

    // Assert
    $page->assertSee('Laravel Developer')
        ->assertDontSee('Software Engineer')
        ->assertNoSmoke();
});

it('removes a favourite from the list', function () {
    // Arrange
    $page = visit('/favourites');

    // Act
    $page->click('[aria-label="Remove Laravel Developer from favourites"]');

    // Assert
    $page->assertSee('No favourites yet');
});
