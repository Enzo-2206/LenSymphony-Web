<?php

namespace Database\Seeders;

use App\Models\Vote;
use App\Models\User;
use App\Models\Arrangement;
use Illuminate\Database\Seeder;

class VoteSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $arrangements = Arrangement::all();

        // Sécurité : s'il n'y a pas d'users ou d'arrangements, on arrête tout de suite
        if ($users->count() === 0 || $arrangements->count() === 0) {
            $this->command->info('Aucun utilisateur ou arrangement trouvé, passage du VoteSeeder.');
            return;
        }

        $count = 0;
        // Limite de sécurité pour éviter la boucle infinie (max 100 essais)
        $attempts = 0;

        while ($count < 10 && $attempts < 100) {
            $attempts++;

            try {
                Vote::create([
                    'is_like' => rand(0, 1) == 1,
                    'user_id' => $users->random()->id,
                    'arrangement_id' => $arrangements->random()->id,
                ]);
                $count++;
            } catch (\Illuminate\Database\QueryException $e) {
                // Erreur SQL (probablement doublon user_id + arrangement_id)
                // On continue silencieusement car c'est normal avec l'unique constraint
                continue;
            } catch (\Exception $e) {
                // AUTRE ERREUR (Celle qui vous bloque) : On l'affiche et on arrête !
                throw $e;
            }
        }
    }
}
