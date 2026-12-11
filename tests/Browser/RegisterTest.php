<?php

test('the application returns a successful response', function () {
    /** @var \Tests\TestCase $this */
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password')
        ->click('Create Account')
        ->assertPathIs('/');
});

it('require a valid email', function() {
    /** @var \Tests\TestCase $this */
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john')
        ->fill('password', 'password')
        ->click('Create Account')
        ->assertPathIs('/register');
});
