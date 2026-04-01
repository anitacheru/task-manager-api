<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    // 1. CREATE TASK
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tasks')->where(fn($q) => $q->where('due_date', $request->due_date)),
            ],
            'due_date' => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:today'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
        ]);

        $task = Task::create([
            'title'    => $request->title,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status'   => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully.',
            'data'    => $task,
        ], 201);
    }

    // 2. LIST TASKS
    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status');

        if ($status && !in_array($status, ['pending', 'in_progress', 'done'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status. Allowed: pending, in_progress, done.',
            ], 422);
        }

        $tasks = Task::when($status, fn($q) => $q->where('status', $status))
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->orderBy('due_date', 'asc')
            ->get();

        if ($tasks->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => $status ? "No tasks found with status '{$status}'." : 'No tasks found.',
                'data'    => [],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Retrieved {$tasks->count()} task(s).",
            'data'    => $tasks,
        ]);
    }

    // 3. UPDATE STATUS
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['success' => false, 'message' => "Task {$id} not found."], 404);
        }

        $request->validate([
            'status' => ['required', Rule::in(['pending', 'in_progress', 'done'])],
        ]);

        if (!$task->canTransitionTo($request->status)) {
            return response()->json([
                'success'      => false,
                'message'      => "Cannot transition from '{$task->status}' to '{$request->status}'.",
                'allowed_next' => $task->nextStatus(),
            ], 422);
        }

        $task->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => "Status updated to '{$request->status}'.",
            'data'    => $task,
        ]);
    }

    // 4. DELETE TASK
    public function destroy(int $id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['success' => false, 'message' => "Task {$id} not found."], 404);
        }

        if (!$task->isDeletable()) {
            return response()->json([
                'success' => false,
                'message' => 'Only completed tasks can be deleted.',
                'hint'    => "Move task to 'done' first.",
            ], 403);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => "Task '{$task->title}' deleted successfully.",
        ]);
    }

    // 5. DAILY REPORT
    public function report(Request $request): JsonResponse
    {
        $request->validate([
            'date' => ['required', 'date', 'date_format:Y-m-d'],
        ]);

        $date  = $request->query('date');
        $tasks = Task::whereDate('due_date', $date)->get();

        $summary = [];
        foreach (['high', 'medium', 'low'] as $priority) {
            foreach (['pending', 'in_progress', 'done'] as $status) {
                $summary[$priority][$status] = $tasks
                    ->where('priority', $priority)
                    ->where('status', $status)
                    ->count();
            }
        }

        return response()->json([
            'success' => true,
            'date'    => $date,
            'total'   => $tasks->count(),
            'summary' => $summary,
        ]);
    }
}