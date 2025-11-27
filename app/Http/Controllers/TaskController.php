<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\TaskDeadlineWarningMail;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'nullable|integer|min:1|max:3',
        ]);

        $task = Task::create([
            'project_id' => $request->project_id,
            'assigned_to' => $request->assigned_to,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'priority' => $request->priority ?? 1,
            'status' => 'pending',
        ]);

        // Create notification for assigned user
        if ($request->assigned_to) {
            Notification::create([
                'user_id' => $request->assigned_to,
                'title' => 'Task Baru Ditetapkan',
                'message' => "Anda ditugaskan untuk: {$task->title}",
                'type' => 'deadline',
                'due_date' => $request->due_date,
                'related_type' => 'task',
                'related_id' => $task->id,
            ]);

            $dueSoon = $request->due_date ? Carbon::parse($request->due_date)->between(Carbon::now(), Carbon::now()->addDays(2)) : false;
            if ($dueSoon && $task->assignedUser && $task->assignedUser->email) {
                Mail::to($task->assignedUser->email)->send(new TaskDeadlineWarningMail($task));
            }

            $project = $task->project;
            if ($dueSoon && $project && $project->team && $project->team->owner && $project->team->owner->email) {
                Mail::to($project->team->owner->email)->send(new TaskDeadlineWarningMail($task));
            }
        }

        return redirect()->back()->with('success', 'Task berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|integer|min:1|max:3',
        ]);

        $task->update($request->all());

        return redirect()->back()->with('success', 'Task berhasil diupdate!');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->back()->with('success', 'Task berhasil dihapus!');
    }
}

