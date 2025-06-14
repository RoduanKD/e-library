<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $superAdminRole = Role::create(['name' => 'super_admin']);

        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'roduankd@madewithlove.com',
        ])->assignRole($superAdminRole);
    }
}
