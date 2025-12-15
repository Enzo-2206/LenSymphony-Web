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

        if ($users->count() === 0 || $arrangements->count() === 0) {
            $this->command->info('Aucun utilisateur ou arrangement trouvé, passage du VoteSeeder.');
            return;
        }

        $count = 0;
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

                continue;
            } catch (\Exception $e) {
                throw $e;
            }
        }
    }
}
