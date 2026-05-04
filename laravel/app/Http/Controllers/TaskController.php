<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request)
{
    \App\Models\Task::create([
        'task_name' => $request->task_name
    ]);

    return redirect()->back();
}
}
