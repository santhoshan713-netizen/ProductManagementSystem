<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = ['view products', 'create products', 'edit products', 'delete products'];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::findOrCreate('Admin')->syncPermissions($permissions);
        Role::findOrCreate('Editor')->syncPermissions(['view products', 'create products', 'edit products']);
        Role::findOrCreate('Viewer')->syncPermissions(['view products']);

        foreach (['Admin', 'Editor', 'Viewer'] as $role) {
            $user = User::updateOrCreate(
                ['email' => strtolower($role) . '@example.com'],
                ['name' => $role . ' User', 'password' => Hash::make('password')]
            );

            $user->syncRoles([$role]);
        }

        $admin = User::where('email', 'admin@example.com')->first();

        $products = [
            ['title' => 'Wireless Headphones', 'description' => 'Comfortable headphones with clear sound.', 'price' => 12500],
            ['title' => 'Laptop Stand', 'description' => 'Adjustable aluminium stand for your desk.', 'price' => 4800],
            ['title' => 'USB Keyboard', 'description' => 'Full-size keyboard with quiet keys.', 'price' => 3200],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['title' => $product['title']],
                $product + ['user_id' => $admin->id]
            );
        }
    }
}