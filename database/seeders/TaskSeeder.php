<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::first();

        if (! $project) {
            return;
        }

        Task::factory()->count(30)->for($project)->create();
    }
}
