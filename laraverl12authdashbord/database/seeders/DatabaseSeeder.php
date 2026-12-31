<?php

namespace Database\Seeders;

use App\Models\Categroy;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //User::factory(10)->create();
        //Categroy::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

         User::create([
            'name' => 'yeasin',
            'email' => 'yeassinarafat5331@gmail.com',
            'password' => Hash::make('arafat030'),

        ]);
        Categroy::factory(30)->create();
        Product::factory(200)->create();
    }
}
