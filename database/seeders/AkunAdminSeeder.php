<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunAdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = DatabaseSeeder::resolveSeedPassword();

        $user = User::query()->firstOrNew(['username' => 'admin']);
        $user->name = 'Administrator Contoh';
        $user->email = 'admin@contoh.invalid';
        $user->password = Hash::make($password);
        $user->role = Role::Admin;
        $user->is_active = true;
        $user->save();
    }
}
