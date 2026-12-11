<?php

use Tests\TestCase;

test('the application returns a successful response', function (): void {
    /** @var TestCase $this */
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password')
        ->click('Create Account')
        ->assertPathIs('/');
});

it('require a valid email', function (): void {
    /** @var TestCase $this */
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john')
        ->fill('password', 'password')
        ->click('Create Account')
        ->assertPathIs('/register');
});
