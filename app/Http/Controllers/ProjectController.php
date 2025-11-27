<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\ProjectDeadlineWarningMail;

class ProjectController extends Controller
{
    public function index()
    {
        $userTeams = Team::where('owner_id', Auth::id())
            ->orWhereHas('members', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->pluck('id');
        
        $projects = Project::whereIn('team_id', $userTeams)
            ->with(['team', 'tasks', 'campaign'])
            ->latest()
            ->get();

        $urgentProjects = $projects->filter(function($p) {
            return $p->deadline && $p->deadline->between(now(), now()->addDays(2));
        });

        $urgentTasks = Task::whereIn('project_id', $projects->pluck('id'))
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereBetween('due_date', [now(), now()->addDays(2)])
            ->get();
        
        return view('projects.index', compact('projects', 'urgentProjects', 'urgentTasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'deadline' => 'nullable|date',
            'campaign_id' => 'nullable|exists:campaigns,id',
        ]);

        $project = Project::create([
            'team_id' => $request->team_id,
            'campaign_id' => $request->campaign_id,
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'deadline' => $request->deadline,
            'status' => 'planning',
        ]);

        if ($project->deadline && Carbon::parse($project->deadline)->between(Carbon::now(), Carbon::now()->addDays(2))) {
            if ($project->team && $project->team->owner && $project->team->owner->email) {
                Mail::to($project->team->owner->email)->send(new ProjectDeadlineWarningMail($project));
            }
            if ($project->team && $project->team->members) {
                foreach ($project->team->members as $member) {
                    if ($member->email) {
                        Mail::to($member->email)->send(new ProjectDeadlineWarningMail($project));
                    }
                }
            }
        }

        return redirect()->route('projects.index')->with('success', 'Project berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planning,in_progress,review,completed,cancelled',
            'deadline' => 'nullable|date',
        ]);

        $project->update($request->all());

        return redirect()->route('projects.index')->with('success', 'Project berhasil diupdate!');
    }

    public function show($id)
    {
        $project = Project::with(['team.members', 'tasks.assignedUser', 'campaign'])->findOrFail($id);

        $projectDeadlineSoon = $project->deadline && $project->deadline->between(now(), now()->addDays(2));
        $tasksDueSoon = $project->tasks->filter(function($t) {
            return $t->due_date && in_array($t->status, ['pending','in_progress']) && $t->due_date->between(now(), now()->addDays(2));
        });
        
        return view('projects.show', compact('project', 'projectDeadlineSoon', 'tasksDueSoon'));
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project berhasil dihapus!');
    }
}

