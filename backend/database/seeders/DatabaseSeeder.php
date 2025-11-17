<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Appel des seeders spécifiques pour peupler les tables
        $this->call([
            ServiceSeeder::class, 
            // Ajoutez ici tout autre seeder que vous créez (ex: UserSeeder::class, ...)
        ]);

        // Les exemples de factory pour les utilisateurs sont laissés en commentaire :
        // \App\Models\User::factory(10)->create();
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}