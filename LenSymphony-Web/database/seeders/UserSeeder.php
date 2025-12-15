<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Les comptes obligatoires (Sujet)
        User::factory()->create([
            'username' => 'Jean',
            'email' => 'Jean.Lepetit@domain.fr',
            'role' => 'utilisateur',
            'password' => Hash::make('GrosSecret25')
        ]);

        User::factory()->create([
            'username' => 'Gerard',
            'email' => 'Gerard.Getta@domain.fr',
            'role' => 'arrangeur',
            'password' => Hash::make('GrosSecret25')
        ]);

        User::factory()->create([
            'username' => 'Robert',
            'email' => 'Robert.Manitou@domain.fr',
            'role' => 'administrateur',
            'password' => Hash::make('GrosSecret25')
        ]);

        User::factory(7)->create();
    }
}
