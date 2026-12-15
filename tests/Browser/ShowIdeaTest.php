<?php

use App\Models\Idea;
use App\Models\User;
use Tests\TestCase;

test('must be signed in to view idea', function (): void {
    /** @var TestCase $this */
    $idea = Idea::factory()->create();

    $this->get(route('idea.show', $idea))->assertRedirectToRoute('login');
});

test('disallow accessing an idea you did not create', function (): void {
    /** @var TestCase $this */
    $user = User::factory()->create();

    $this->actingAs($user);

    $idea = Idea::factory()->create();

    $this->get(route('idea.show', $idea))->assertForbidden();
});
