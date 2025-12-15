<?php

namespace Database\Seeders;

use App\Models\Arrangement;
use App\Models\Partition;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArrangementSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $partitions = Partition::all();

        Arrangement::factory(10)
            ->recycle($users)      // Auteur de l'arrangement
            ->recycle($partitions) // Partition liée
            ->create();
    }
}
