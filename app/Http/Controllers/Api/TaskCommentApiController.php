<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskCommentApiController extends ApiController
{
    public function index(Task $task)
    {
        $this->authorize('view', $task);

        return $this->success([
            'data' => $task->comments()->with('user')->latest()->get(),
        ], 'Comments fetched successfully');
    }

    public function store(Request $request, Task $task)
    {
        $this->authorize('view', $task);

        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $comment = $task->comments()->create($validated + [
            'user_id' => $request->user()->id,
        ]);

        return $this->success(['data' => $comment->load('user')], 'Comment created successfully', 201);
    }
}
