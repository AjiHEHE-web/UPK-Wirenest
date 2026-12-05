<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;

it('creates an admin account that can log in with its username', function () {
    config()->set('admin.seed_admin', [
        'name' => 'Admin Toko',
        'username' => 'admin',
        'email' => 'admin@example.test',
        'no_hp' => '',
        'alamat' => '',
        'password' => 'strong-test-password',
    ]);

    $this->seed(AdminUserSeeder::class);
    $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();

    $this->post(route('login'), [
        'email' => 'admin',
        'password' => 'admin123',
    ])
        ->assertRedirect(route('admin.dashboard', absolute: false));

    $this->assertAuthenticatedAs($admin);
    expect($admin->role)->toBe('admin');
});
