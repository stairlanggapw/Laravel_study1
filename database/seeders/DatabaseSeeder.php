<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $User = User::factory()->create([
            'name' => 'Stefanus Airlangga P.W',
            'username' => 'stef',
            'email' => Str::random(10) . '@example.com',
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);

        $User = User::factory(9)->create()->prepend($User);
        
        $categories = Category::factory(3)->create();

        Post::factory(20)->recycle($User)->recycle($categories)->create();
    }
}
