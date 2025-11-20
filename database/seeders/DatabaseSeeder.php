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
        $user = User::factory()->create([
            'firstName' => 'Ewen',
            'lastName' => 'Tonnerre',
            'email' => 'ewen.tonnerre18@gmail.com',
        ]);
    }
}
