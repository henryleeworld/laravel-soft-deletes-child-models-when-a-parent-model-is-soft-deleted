<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $authors = [
            [
                'id'   => 1,
                'name' => __('Sakuragi Hanamichi'),
            ],
            [
                'id'   => 2,
                'name' => __('Rukawa Kaede'),
            ],
        ];
        Author::insert($authors);
    }
}
