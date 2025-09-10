<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $posts = [];
        for ($i = 0; $i < 100; $i++) {
            $posts[] = [
                'comment' => $faker->paragraph(rand(2, 5)),
                'like' => $faker->numberBetween(0, 1000),
                'share_total' => $faker->numberBetween(0, 500),
                'created_at' => $faker->dateTimeBetween('-1 year', 'now'),
                'updated_at' => now(),
            ];
        }

        DB::table('posts')->insert($posts);
    }
}
