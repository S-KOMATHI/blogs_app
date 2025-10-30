<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student; // Make sure to import your Student model
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Student::factory()->count(100)->create();
    }
}
