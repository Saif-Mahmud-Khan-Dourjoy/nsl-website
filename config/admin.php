<?php

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
| The single admin account is created by AdminUserSeeder from these values.
| Never commit real credentials: set them in .env only.
*/

return [
    'name' => env('ADMIN_NAME', 'Neural Soft Admin'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),

    'per_page' => 15,

    // Failed login attempts allowed per minute for one email + IP.
    'login_attempts' => 5,
];
