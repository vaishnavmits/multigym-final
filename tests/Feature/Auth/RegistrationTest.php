<?php

test('registration screen redirects to platform registration page', function () {
    $response = $this->get('/register');

    $response->assertRedirect(route('platform.register'));
});

test('register POST redirects to platform registration page', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect(route('platform.register'));
});
