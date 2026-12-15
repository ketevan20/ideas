<?php

use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

test('the application returns a successful response', function (): void {
    /** @var TestCase $this */
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password')
        ->click('Create Account')
        ->assertRoute('idea.index');

    $this->assertAuthenticated();

    expect(Auth::user())->toMatchArray([
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ]);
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
