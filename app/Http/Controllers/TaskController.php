<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\Staff;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create(Project $project)
    {
        $staff = Staff::where('active', true)->orderBy('name')->get();

        return view('tasks.create', compact('project', 'staff'));
    }

    public function store(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'assigned_to' => 'nullable|exists:staff,id',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
        ]);

        $project->tasks()->create(array_merge(
            $request->only(['title', 'description', 'assigned_to', 'priority', 'due_date']),
            ['status' => $request->status ?? 'pending']
        ));

        return redirect()->route('projects.show', $project)->with('success', 'Task created successfully.');
    }

    public function edit(Project $project, Task $task)
    {
        $staff = Staff::where('active', true)->orderBy('name')->get();

        return view('tasks.edit', compact('project', 'task', 'staff'));
    }

    public function update(Request $request, Project $project, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'assigned_to' => 'nullable|exists:staff,id',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'status' => 'nullable|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);

        $task->update($request->only([
            'title', 'description', 'assigned_to', 'priority', 'status', 'due_date',
        ]));

        if ($request->status === 'completed' && !$task->completed_date) {
            $task->update(['completed_date' => now()]);
        }

        return redirect()->route('projects.show', $project)->with('success', 'Task updated successfully.');
    }

    public function destroy(Project $project, Task $task)
    {
        $task->delete();

        return redirect()->route('projects.show', $project)->with('success', 'Task deleted successfully.');
    }

    public function updateStatus(Request $request, Project $project, Task $task)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update([
            'status' => $request->status,
            'completed_date' => $request->status === 'completed' ? now() : null,
        ]);

        return back()->with('success', 'Task status updated.');
    }
}
