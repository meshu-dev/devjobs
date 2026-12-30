<?php

use App\Enums\UserEnum;
use App\Models\SystemLog;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::find(UserEnum::MAIN->value));
});

it('shows the import history', function () {
    // Arrange & Act
    $page = visit('/logs');

    // Assert
    $page->assertSee('Job importer ran successfully')
        ->assertSee('3 new jobs')
        ->assertNoSmoke();
});

it('says when there have been no imports', function () {
    // Arrange
    SystemLog::query()->delete();

    // Act
    $page = visit('/logs');

    // Assert
    $page->assertSee('No imports yet');
});
