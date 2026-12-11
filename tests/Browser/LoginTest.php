<?php

use App\Models\User;

it('login', function () {
    /** @var \Tests\TestCase $this */
    $user = User::factory()->create(['password' => 'password']);

    visit('/register')
        ->fill('email', $user->email)
        ->fill('password', 'password')
        ->click('@login-button')
        ->assertPathIs('/');

    $this->assertAuthenticated();
});

it('logout', function() {
    /** @var \Tests\TestCase $this */
    $user = User::factory()->create(['password' => 'password']);

    $this->actingAs($user);

    visit('/')
        ->click('Log Out');

    $this->assertGuest();
});
