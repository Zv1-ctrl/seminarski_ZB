<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

public function run()
{
    $adminRole = \App\Models\Role::create(['name' => 'Administrator', 'slug' => 'admin']);
    $journalRole = \App\Models\Role::create(['name' => 'Journalist', 'slug' => 'journalist']);
    $userRole = \App\Models\Role::create(['name' => 'User', 'slug' => 'user']);

    \App\Models\User::create([
        'name' => 'Super',
        'surname' => 'Admin',
        'email' => 'admin@admin.com',
        'password' => bcrypt('lozinka123'),
        'role_id' => $adminRole->id,
    ]);

    \App\Models\User::create([
        'name' => 'Tomislav',
        'surname' => 'Horvat',
        'email' => 'tomislav@test.com',
        'password' => bcrypt('lozinka123'),
        'role_id' => $journalRole->id,
    ]);

    \App\Models\User::create([
        'name' => 'Pero',
        'surname' => 'Perić',
        'email' => 'pero@test.com',
        'password' => bcrypt('lozinka123'),
        'role_id' => $userRole->id,
    ]);
}
}
