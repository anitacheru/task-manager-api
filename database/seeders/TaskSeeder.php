<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        $tasks = [
            ['title' => 'Fix critical production bug', 'due_date' => $today->copy()->addDay(), 'priority' => 'high', 'status' => 'in_progress'],
            ['title' => 'Security patch deployment', 'due_date' => $today->copy()->addDays(2), 'priority' => 'high', 'status' => 'pending'],
            ['title' => 'Client demo preparation', 'due_date' => $today->copy()->addDays(3), 'priority' => 'high', 'status' => 'done'],
            ['title' => 'Write unit tests', 'due_date' => $today->copy()->addDays(4), 'priority' => 'medium', 'status' => 'pending'],
            ['title' => 'Update API documentation', 'due_date' => $today->copy()->addDays(5), 'priority' => 'medium', 'status' => 'in_progress'],
            ['title' => 'Code review for PR', 'due_date' => $today->copy()->addDays(2), 'priority' => 'medium', 'status' => 'done'],
            ['title' => 'Refactor payment module', 'due_date' => $today->copy()->addDays(10), 'priority' => 'low', 'status' => 'pending'],
            ['title' => 'Cleanup unused CSS', 'due_date' => $today->copy()->addDays(14), 'priority' => 'low', 'status' => 'done'],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
