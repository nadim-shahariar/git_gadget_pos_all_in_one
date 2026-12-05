<?php

namespace Modules\Project\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Project\Entities\Project;
use Modules\Project\Entities\ProjectTask;

class ProjectController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $projects = Project::with('tasks')
            ->where('business_id', $this->businessId())
            ->orderByDesc('id')
            ->get();

        return view('project::index', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:191',
            'budget' => 'nullable|numeric|min:0',
        ]);

        Project::create([
            'business_id' => $this->businessId(),
            'name' => $request->name,
            'client' => $request->client,
            'budget' => $request->budget ?: 0,
            'start_date' => $request->start_date ?: now()->toDateString(),
            'due_date' => $request->due_date ?: null,
            'note' => $request->note,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Project created.']);
    }

    public function destroy($id)
    {
        $project = Project::where('business_id', $this->businessId())->findOrFail($id);
        $project->tasks()->delete();
        $project->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Project removed.']);
    }

    public function storeTask(Request $request, $id)
    {
        $request->validate(['title' => 'required|max:191']);

        $project = Project::where('business_id', $this->businessId())->findOrFail($id);

        ProjectTask::create([
            'project_id' => $project->id,
            'title' => $request->title,
            'assigned_to' => $request->assigned_to,
            'due_date' => $request->due_date ?: null,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Task added.']);
    }

    public function toggleTask($id)
    {
        $task = ProjectTask::whereHas('project', function ($query) {
            $query->where('business_id', $this->businessId());
        })->findOrFail($id);

        $task->is_done = ! $task->is_done;
        $task->save();

        return back();
    }
}
