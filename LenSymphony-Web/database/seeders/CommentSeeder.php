<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\User;
use App\Models\Arrangement;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $arrangements = Arrangement::all();

        if ($users->isEmpty()) {
            $users = User::factory(10)->create();
        }
        if ($arrangements->isEmpty()) {
            $arrangements = Arrangement::factory(5)->create();
        }

        Comment::factory(10)
            ->recycle($users)
            ->recycle($arrangements)
            ->create();
    }
}
