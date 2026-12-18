<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\Category;
use App\Models\Event;
use App\Models\Post;
use App\Models\Sport;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@kpc.test',
            'role' => 'admin',
            'password' => '12345',
        ]);

        $editor = User::factory()->create([
            'name' => 'editor',
            'email' => 'editor@kpc.test',
            'password' => '12345',
        ]);

        $categories = collect(['News', 'Sports'])->map(fn (string $name) => Category::factory()->create([
            'name' => ['en' => $name, 'ar' => '', 'ckb' => ''],
        ]));

        $tags = Tag::factory(5)->create();

        Post::factory(10)
            ->recycle([$admin, $editor])
            ->recycle($categories)
            ->create()
            ->each(fn (Post $post) => $post->tags()->attach($tags->random(2)));

        $sports = Sport::factory(5)->create();

        $athletes = Athlete::factory(10)->recycle($sports)->create();

        Event::factory(3)->create()->each(
            fn (Event $event) => $event->athletes()->attach($athletes->random(3))
        );
    }
}
