<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // Отключаем проверку foreign keys
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Очищаем таблицы в правильном порядке
        \App\Models\Media::truncate();
        \App\Models\User::truncate();
        
        // Включаем проверку обратно
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Создаем тестовые данные
        \App\Models\User::factory()->create([
            'email' => 'user' . rand(1, 1000) . '@example.com'
        ]);
        
        \App\Models\Media::factory(20)->create();
}
}
