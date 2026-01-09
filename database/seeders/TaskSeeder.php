<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Seeds the database with sample task data.
     */
    public function run(): void
    {
        // Create 10 sample tasks using the factory
        Task::factory()->count(10)->create();
    }
}
