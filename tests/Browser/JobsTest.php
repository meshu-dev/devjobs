<?php

use App\Enums\JobEnum;
use App\Enums\UserEnum;
use App\Models\Job;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::find(UserEnum::MAIN->value));
});

it('lists the jobs of the signed in user', function () {
    // Arrange & Act
    $page = visit('/');

    // Assert
    $page->assertSee('3 jobs')
        ->assertSee('Software Engineer')
        ->assertSee('PHP Developer')
        ->assertSee('Laravel Developer')
        ->assertDontSee('Senior PHP Developer')
        ->assertNoSmoke();
});

it('adds a job to favourites from the list', function () {
    // Arrange
    $page = visit('/');

    // Act
    $page->click('[aria-label="Add Software Engineer to favourites"]');

    // Assert
    $page->assertPresent('[aria-label="Remove Software Engineer from favourites"]');

    expect(Job::find(JobEnum::SOFTWARE_ENGINEER->value)->favourited)->toBeTruthy();
});

it('opens a job and goes back to the list', function () {
    // Arrange
    $page = visit('/');

    // Act & Assert
    $page->click('Software Engineer')
        ->assertPathIs('/view/'.JobEnum::SOFTWARE_ENGINEER->value)
        ->assertSee('Add to favourites')
        ->click('a.mb-4[href="/"]')
        ->assertSee('3 jobs')
        ->assertPathIs('/')
        ->assertNoJavaScriptErrors();
});

it('adds and removes a favourite from the job page', function () {
    // Arrange
    $page = visit('/view/'.JobEnum::SOFTWARE_ENGINEER->value);

    // Act & Assert
    $page->click('Add to favourites')
        ->assertSee('Remove from favourites')
        ->click('Remove from favourites')
        ->assertSee('Add to favourites')
        ->assertNoJavaScriptErrors();
});

it('pages through a long list', function () {
    // Arrange
    config(['jobs.pagination.page_limit' => 2]);
    $page = visit('/');

    // Act
    $page->assertDontSee('Laravel Developer')
        ->click('[aria-label="Go to page 2"]');

    // Assert
    $page->assertSee('Laravel Developer')
        ->assertNoJavaScriptErrors();
});

it('says when there are no jobs', function () {
    // Arrange
    Job::query()->delete();

    // Act
    $page = visit('/');

    // Assert
    $page->assertSee('No jobs yet');
});
