<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        return $request->user()->tasks()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|min:5|max:120',
            'description'=>'nullable',
            'status'=>'required|in:new,in_progress,done,archived',
            'priority'=>'required|integer|min:1|max:5',
            'due_date'=>'nullable|date',
            'karada_project'=>'required|in:karada_u,prohuntr,other',
        ]);

        $task = new Task($data);
        $task->user()->associate($request->user());
        $task->save();

        return $task;
    }

    public function show(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) abort(403);
        return $task;
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) abort(403);

        $data = $request->validate([
            'title'=>'required|min:5|max:120',
            'description'=>'nullable',
            'status'=>'required|in:new,in_progress,done,archived',
            'priority'=>'required|integer|min:1|max:5',
            'due_date'=>'nullable|date',
            'karada_project'=>'required|in:karada_u,prohuntr,other',
        ]);

        $task->update($data);
        return $task;
    }

    public function destroy(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) abort(403);

        $task->delete();
        return ['message'=>'Deleted'];
    }
}
