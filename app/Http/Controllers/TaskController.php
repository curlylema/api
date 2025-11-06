<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     * Просмотр списка задач: GET /tasks
     */
    public function index()
    {
        $tasks = Task::all();
        return response()->json($tasks);
    }

    /**
     * Store a newly created resource in storage.
     * Создание задачи: POST /tasks
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['nullable', 'string', Rule::in(['pending', 'in-progress', 'completed'])],
        ]);

        $task = Task::create($validatedData);

        return response()->json($task, 201); // 201 Created
    }

    /**
     * Display the specified resource.
     * Просмотр одной задачи: GET /tasks/{id}
     */
    public function show(Task $task) // Route Model Binding автоматически найдет задачу по ID
    {
        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     * Обновление задачи: PUT /tasks/{id}
     */
    public function update(Request $request, Task $task) // Route Model Binding
    {
        $validatedData = $request->validate([
            'title' => 'sometimes|required|string|max:255', // 'sometimes' означает, что поле валидируется, только если оно присутствует в запросе
            'description' => 'nullable|string',
            'status' => ['nullable', 'string', Rule::in(['pending', 'in-progress', 'completed'])],
        ]);

        $task->update($validatedData);

        return response()->json($task);
    }

    /**
     * Remove the specified resource from storage.
     * Удаление задачи: DELETE /tasks/{id}
     */
    public function destroy(Task $task) // Route Model Binding
    {
        $task->delete();

        return response()->noContent(); // 204 No Content - стандартный ответ для успешного удаления
    }
}
