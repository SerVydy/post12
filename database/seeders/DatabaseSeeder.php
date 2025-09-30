<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Image;
use App\Models\Post;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       Role::query()->create(['name' => 'admin']);
       Role::query()->create(['name' => 'user']);

        User::query()->create([
            'fio' => 'Админ Админович Админ',
            'email' => 'admin@admin.ru',
            'password' => '1111',
            'role_id' => 1,
        ]);

        Category::factory(30)->create();
        User::factory(5)->create();
        Post::factory(30)->create();
        Tag::factory(30)->create();
        Image::factory(100)->create();

    }
}
