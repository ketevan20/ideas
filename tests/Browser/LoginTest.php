<?php

use App\Models\User;
use Tests\TestCase;

it('login', function (): void {
    /** @var TestCase $this */
    $user = User::factory()->create(['password' => 'password']);

    visit('/login')
        ->fill('email', $user->email)
        ->fill('password', 'password')
        ->click('@login-button')
        ->assertRoute('idea.index');

    $this->assertAuthenticated();
});

it('logout', function (): void {
    /** @var TestCase $this */
    $user = User::factory()->create(['password' => 'password']);

    $this->actingAs($user);

    visit('/')
        ->click('Log Out');

    $this->assertGuest();
});
