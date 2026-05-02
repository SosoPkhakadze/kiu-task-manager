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
        // Create demo account for Soso
        User::create([
            'name'              => 'Soso Pkhakadze',
            'email'             => 'soso@kiu.edu.ge',
            'password'          => \Illuminate\Support\Facades\Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $this->call(TaskSeeder::class);
    }
}
