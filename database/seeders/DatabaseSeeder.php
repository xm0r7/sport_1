<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // شغّل seeders الخاصة بالأدوار وحساب الأدمن
        $this->call([
            RbacSeeder::class,
            AdminUserSeeder::class,
            SettingsSeeder::class,
        ]);
    }
}

