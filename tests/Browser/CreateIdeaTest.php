<?php

use App\Models\Idea;
use App\Models\User;
use Tests\TestCase;

it('creates a new idea', function() {
    /** @var TestCase $this */
    $this->actingAs($user = User::factory()->create());

    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'Some example title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->fill('@new-link', 'http://example.com')
        ->click('@submit-new-link-button')
        ->fill('@new-link', 'http://laravel.com')
        ->click('@submit-new-link-button')
        ->click('Create')
        ->assertPathIs('/ideas');

    expect($user->ideas()->first())->toMatchArray([
        'title' => 'Some example title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => ['http://example.com', 'http://laravel.com']
    ]);
});