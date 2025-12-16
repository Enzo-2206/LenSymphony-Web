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

        if ($users->isEmpty()) {
            $users = User::factory(10)->create();
        }

        if ($partitions->isEmpty()) {
            $partitions = Partition::factory(10)->create();
        }

        Arrangement::factory(10)
            ->recycle($users)
            ->recycle($partitions)
            ->create();
    }
}
