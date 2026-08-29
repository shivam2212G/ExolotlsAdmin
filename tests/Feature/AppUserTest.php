<?php

use App\Models\AppUser;

test('app users can be created with the custom user id', function () {
    AppUser::create([
        'app_user_id' => 123,
        'email' => 'app@example.com',
        'password' => 'secret-password',
    ]);

    $this->assertDatabaseHas('app_users', [
        'app_user_id' => 123,
        'email' => 'app@example.com',
    ]);
});
