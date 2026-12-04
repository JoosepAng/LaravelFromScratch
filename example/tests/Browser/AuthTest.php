<?php

use App\Models\User;

it('register a user', function () {
    // when i visit the register page
    visit('/register')
    ->fill('name', 'John Doe')
    ->fill('email', 'john@example.com')
    ->fill('password', 'password')
    ->fill('password_confirmation', 'password')
    ->press('@register-button')
    ->assertPathIs('/');
    // I should have an account
    expect(User::where('email', 'john@example.com')->exists())->toBe(true);
    $this->assertAuthenticated();

});
