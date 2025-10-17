<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Harry Potter and the Sorcerer\'s Stone',
                'author_id' => 1,
                'published_year' => 1997,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'A Game of Thrones',
                'author_id' => 2,
                'published_year' => 1996,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Kafka on the Shore',
                'author_id' => 3,
                'published_year' => 2002,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'The Alchemist',
                'author_id' => 4,
                'published_year' => 1988,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Murder on the Orient Express',
                'author_id' => 5,
                'published_year' => 1934,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
