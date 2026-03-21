<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $posts = [
            [
                'title'             => __('Often mentions the word "genius"'),
                'author_id'         => 1,
                'parent_deleted_at' => now(),
            ],
            [
                'title'             => __('Outgoing, bold and simple personality'),
                'author_id'         => 1,
                'parent_deleted_at' => null,
            ],
            [
                'title'             => __('He is very competitive and takes the competition more seriously than anyone else.'),
                'author_id'         => 2,
                'parent_deleted_at' => null,
            ],
        ];
        Post::insert($posts);
    }
}
