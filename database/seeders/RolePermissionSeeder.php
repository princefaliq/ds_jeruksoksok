<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cache permission
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Buat permissions
        $permissions = [
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',
            'role.view',
            'role.create',
            'role.edit',
            'role.delete',
            'permission.view',
            'permission.create',
            'permission.edit',
            'permission.delete',
            'setting.view',
            'setting.create',
            'setting.edit',
            'setting.delete',
            'setting.edit-value',
            'category.view',
            'category.create',
            'category.edit',
            'category.delete',
            'article.view',
            'article.create',
            'article.edit',
            'article.delete',
            'menu-item.view',
            'menu-item.create',
            'menu-item.edit',
            'menu-item.delete',

            'page.view',
            'page.create',
            'page.edit',
            'page.delete',

            'tag.view',
            'tag.create',
            'tag.edit',
            'tag.delete',

            'activity-log.view',
            'activity-log.delete',

            'hero-slide.view',
            'hero-slide.create',
            'hero-slide.edit',
            'hero-slide.delete',

            'profil.edit',

            'layanan-terkait.view',
            'layanan-terkait.create',
            'layanan-terkait.edit',
            'layanan-terkait.delete',

            'galeri.view',
            'galeri.create',
            'galeri.edit',
            'galeri.delete'

        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

         // ==========================================
        // 2. Buat roles dan assign permission
        // ==========================================

        // Role 1: Super Admin (Mendapatkan semua permission)
        $superAdmin = Role::firstOrCreate(['name' => 'super admin']);
        $superAdmin->syncPermissions(Permission::all());

        // Role 2: Admin (Bisa kelola dokumen & artikel, TAPI tidak bisa atur setting/menu)
        $admin = Role::firstOrCreate(['name' => 'admin website']);
        $admin->syncPermissions([
            'user.view', 'user.create', 'user.edit', 'user.delete',
            'article.view', 'article.create', 'article.edit', 'article.delete',
            'menu-item.view',
            'menu-item.create',
            'menu-item.edit',
            'menu-item.delete',
            'page.view',
            'page.create',
            'page.edit',
            'page.delete',
            'activity-log.view',
            'activity-log.delete',
            'hero-slide.view',
            'hero-slide.create',
            'hero-slide.edit',
            'hero-slide.delete',

            'profil.edit',

            'layanan-terkait.view',
            'layanan-terkait.create',
            'layanan-terkait.edit',
            'layanan-terkait.delete',

            'galeri.view',
            'galeri.create',
            'galeri.edit',
            'galeri.delete'

        ]);

    
        
    }
}
