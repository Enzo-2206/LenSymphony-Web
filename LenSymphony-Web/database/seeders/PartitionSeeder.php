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

        Partition::factory(10)
            ->recycle($users)
            ->create();
    }
}
