<?php

namespace Database\Seeders;

use App\Models\Partition;
use App\Models\User;
use Illuminate\Database\Seeder;

class PartitionSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $users = User::factory(10)->create();
        }
        Partition::factory(10)
            ->recycle($users)
            ->create();
    }
}
