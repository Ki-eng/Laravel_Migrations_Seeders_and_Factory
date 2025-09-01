<?php

namespace Database\Seeders;

use App\Models\student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // if we want to use factory method direct in DatabaseSeeder file 

        // student::factory(10)->create();

        //  student::factory()->count(5)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);




        // if we want to use factory method through self made seeder file

        $this->call([
            StudentSeeder::class
        ]);



    }
}
