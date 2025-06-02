<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MediaItem;
use App\Models\User;

class MediaItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        MediaItem::create([
            'user_id' => $user->id,
            'title' => 'Интерстеллар',
            'type' => 'movie',
            'status' => 'completed',
            'rating' => 9,
        ]);
    }
}
