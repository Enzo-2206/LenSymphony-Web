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
        $arrangements = Arrangement::all();
        $instruments = Instrument::all();

        Track::factory(10)
            ->recycle($arrangements)
            ->recycle($instruments)
            ->create();
    }
}
