<?php

namespace Database\Seeders;

use App\Modules\Auth\Models\User;
use App\Modules\Post\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::factory(5)->create();
        $users->each(function ($user) {
            $user->posts()->saveMany(Post::factory(5)->make(['user_id' => $user->id]));
        });
    }
}
