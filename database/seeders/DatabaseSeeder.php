<?php

namespace Database\Seeders;


use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'user',
            'email' => 'user@gmail.com',
            'password' => bcrypt('12345'),
            'role' => 'user',
            'phone' => '081234567890',
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345'),
            'role' => 'admin',
            'phone' => '123456789011',
        ]);

        User::factory()->create([
            'name' => 'donatur',
            'email' => 'donatur@gmail.com',
            'password' => bcrypt('12345'),
            'role' => 'donatur',
            'phone' => '098765432112',
        ]);

        User::factory()->create([
            'name' => 'sr',
            'email' => 'sr@gmail.com',
            'password' => bcrypt('12345'),
            'role' => 'sr',
            'phone' => '6152525225276',
        ]);


        // Article::factory(0)->create();
    }
}