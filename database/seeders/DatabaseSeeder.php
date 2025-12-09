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
        // Roles and permissions must be seeded first
        $this->call(RolesAndPermissionsSeeder::class);

        // Demo data includes users, companies, branches, deliveries, and packages
        $this->call(DemoDataSeeder::class);
    }
}
