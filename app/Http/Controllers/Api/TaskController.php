<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskCollection;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Task Controller
 *
 * Handles all CRUD operations for tasks with pagination and filtering support.
 *
 * @package App\Http\Controllers\Api
 */
class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     *
     * Supports pagination (10 per page) and filtering by status.
     *
     * @param Request $request
     * @return TaskCollection
     */
    public function index(Request $request): TaskCollection
    {
        try {
            $query = Task::query();

            // Filter by status if provided
            if ($request->has('status') && in_array($request->status, ['pending', 'in_progress', 'completed'])) {
                $query->where('status', $request->status);
            }

            // Paginate results (10 per page)
            $tasks = $query->orderBy('created_at', 'desc')->paginate(10);

            return new TaskCollection($tasks);
        } catch (\Exception $e) {
            Log::error('Error fetching tasks: ' . $e->getMessage());
            abort(500, 'An error occurred while fetching tasks.');
        }
    }

    /**
     * Store a newly created task in storage.
     *
     * @param StoreTaskRequest $request
     * @return JsonResponse
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        try {
            $task = Task::create($request->validated());

            return (new TaskResource($task))
                ->response()
                ->setStatusCode(201);
        } catch (\Exception $e) {
            Log::error('Error creating task: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while creating the task.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified task.
     *
     * @param int $id
     * @return TaskResource|JsonResponse
     */
    public function show(int $id): TaskResource|JsonResponse
    {
        try {
            $task = Task::findOrFail($id);
            return new TaskResource($task);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Task not found.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error fetching task: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching the task.',
            ], 500);
        }
    }

    /**
     * Update the specified task in storage.
     *
     * @param UpdateTaskRequest $request
     * @param int $id
     * @return TaskResource|JsonResponse
     */
    public function update(UpdateTaskRequest $request, int $id): TaskResource|JsonResponse
    {
        try {
            $task = Task::findOrFail($id);
            $task->update($request->validated());

            return new TaskResource($task->fresh());
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Task not found.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error updating task: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while updating the task.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified task from storage (soft delete).
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $task = Task::findOrFail($id);
            $task->delete();

            return response()->json(null, 204);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Task not found.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting task: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while deleting the task.',
            ], 500);
        }
    }
}
