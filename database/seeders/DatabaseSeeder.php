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

        User::factory()->create([
            'name' => 'Admin Yuureco',
            'email' => 'admin@yuureco.co.id',
            'password' => \Illuminate\Support\Facades\Hash::make('yuureco-crm2026#'),
        ]);

        $this->call([
            // CustomerSeeder::class,
            // LeadSeeder::class,
        ]);
    }
}
