<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            RolePermissionSeeder::class,
            SettingSeeder::class,
        ]);
        $user = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'super_admin@id',
            'password'=> bcrypt('@qlaN#2801'),
            'email_verified_at' => now(),
        ]);
        $user->assignRole('super admin');

        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@web',
            'password'=> bcrypt('New@Webs1te'),
            'email_verified_at' => now(),
        ]);
        $user->assignRole('admin website');
        
    }
}
