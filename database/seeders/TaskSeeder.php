<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::all()->each(function (Project $project) {
            Task::factory(10)
                ->for($project)
                ->state(new Sequence(
                    fn ($sequence) => ['order' => $sequence->index + 1]
                ))->create();
        });
    }
}
