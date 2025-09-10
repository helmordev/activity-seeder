<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $statuses = ['available', 'low_stock', 'out_of_stock', 'pending_restock', 'discontinued'];
        $products = [];
        for ($i = 0; $i < 100; $i++) {
            $products[] = [
                'title' => $faker->sentence(rand(2, 4)),
                'description' => $faker->paragraph(rand(3, 6)),
                'status' => $faker->randomElement($statuses),
                'created_at' => $faker->dateTimeBetween('-1 year', 'now'),
                'updated_at' => now(),
            ];
        }

        DB::table('products')->insert($products);
    }
}
