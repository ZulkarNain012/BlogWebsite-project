<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('categories')->insert(collect([
        ['name' => 'Technology', 'description' => 'Technology Products'],
        ['name' => 'Electronics', 'description' => 'Electronic Products'],
        ['name' => 'Fashion', 'description' => 'Fashion Products'],
        ['name' => 'Sports', 'description' => 'Sports Products'],
        ['name' => 'Books', 'description' => 'Educational Books'],])->map(fn ($category) => array_merge($category, [
                'created_at' => now(),
                'updated_at' => now(),
            ]))->all()
        );
    }
}
