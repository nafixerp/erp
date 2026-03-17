<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\Staff;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('client', 'manager');

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }

        $projects = $query->orderByDesc('created_at')->paginate(25);
        $clients = Client::where('active', true)->orderBy('name')->get();

        return view('projects.index', compact('projects', 'clients'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $staff = Staff::where('active', true)->orderBy('name')->get();

        return view('projects.create', compact('clients', 'staff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'client_id' => 'nullable|exists:clients,id',
            'manager_id' => 'nullable|exists:staff,id',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
        ]);

        $project = Project::create($request->only([
            'name', 'description', 'client_id', 'start_date', 'end_date',
            'budget', 'status', 'manager_id',
        ]));

        return redirect()->route('projects.show', $project)->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $project->load('tasks.assignee', 'client', 'manager');

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $staff = Staff::where('active', true)->orderBy('name')->get();

        return view('projects.edit', compact('project', 'clients', 'staff'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'client_id' => 'nullable|exists:clients,id',
            'manager_id' => 'nullable|exists:staff,id',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
        ]);

        $project->update($request->only([
            'name', 'description', 'client_id', 'start_date', 'end_date',
            'budget', 'cost', 'status', 'manager_id',
        ]));

        return redirect()->route('projects.show', $project)->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        if ($project->tasks()->exists()) {
            return back()->with('error', 'Cannot delete project with existing tasks. Please remove all tasks first.');
        }

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
