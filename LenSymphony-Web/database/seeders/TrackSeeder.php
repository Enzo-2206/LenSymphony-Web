<?php

namespace Database\Seeders;

use App\Models\Track;
use App\Models\Arrangement;
use App\Models\Instrument;
use Illuminate\Database\Seeder;

class TrackSeeder extends Seeder
{
    public function run(): void
    {
        Track::factory()->count(10)->create();
    }
}
