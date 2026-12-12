<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in the environment before seeding the administrator.');
        }

        $admin = User::firstOrNew(['email' => $email]);

        $admin->name = 'Administrateur';
        $admin->first_name = 'Admin';
        $admin->last_name = 'ASIMM';
        $admin->role_id = Role::where('name', 'admin')->value('id');

        // Mot de passe défini seulement à la création
        if (! $admin->exists) {
            $admin->password = Hash::make($password);
        }

        $admin->save();
    }
}
