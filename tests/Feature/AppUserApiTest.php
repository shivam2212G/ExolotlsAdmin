<?php

use App\Models\AppUser;
use Illuminate\Support\Facades\Hash;

test('user can register and receive a token', function () {
    $response = $this->postJson('/api/register', [
        'app_user_name' => 'New User',
        'email' => 'newuser@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);

    $response->assertOk()
        ->assertJsonPath('user.app_user_name', 'New User')
        ->assertJsonPath('user.email', 'newuser@example.com')
        ->assertJsonStructure([
            'token',
            'user' => ['app_user_id', 'app_user_name', 'email'],
        ]);

    $this->assertDatabaseHas('app_users', [
        'email' => 'newuser@example.com',
    ]);
});

test('user can login and receive a token', function () {
    AppUser::create([
        'app_user_name' => 'Login User',
        'email' => 'login@example.com',
        'password' => Hash::make('secret123'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'login@example.com',
        'password' => 'secret123',
    ]);

    $response->assertOk()
        ->assertJsonPath('user.app_user_name', 'Login User')
        ->assertJsonPath('user.email', 'login@example.com')
        ->assertJsonStructure([
            'token',
            'user' => ['app_user_id', 'app_user_name', 'email'],
        ]);
});

test('user can logout and invalidate token', function () {
    $user = AppUser::create([
        'app_user_name' => 'Logout User',
        'email' => 'logout@example.com',
        'password' => Hash::make('secret123'),
        'api_token' => 'logout-token-123',
    ]);

    $response = $this->postJson('/api/logout', ['token' => 'logout-token-123']);

    $response->assertOk()
        ->assertJsonPath('message', 'Logged out successfully');

    $this->assertDatabaseHas('app_users', [
        'app_user_id' => $user->app_user_id,
        'api_token' => null,
    ]);
});
