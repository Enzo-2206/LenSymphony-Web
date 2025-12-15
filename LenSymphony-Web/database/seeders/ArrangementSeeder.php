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
        Arrangement::factory(10)->create();
    }
}
