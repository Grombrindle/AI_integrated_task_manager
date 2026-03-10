<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Task;
use App\Models\User;
use App\Services\AINoteProcessor;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request, AINoteProcessor $ai)
    {
        $request->validate([
            'note' => 'required|string',
        ]);

        // Save the note (optional, for history)
        $note = Note::create([
            'content' => $request->note,
            'user_id' => Auth::id() ?? 1, // fallback for testing
        ]);

        // Process with AI
        $tasksData = $ai->processNote($request->note);

        $createdTasks = [];

        // Match suggested assignees to actual users
        foreach ($tasksData as $taskItem) {
            $title = $taskItem['title'] ?? 'Untitled task';
            $description = $taskItem['description'] ?? '';
            $suggested = $taskItem['assigned_to_role_or_name'] ?? '';

            // Try to find a user by name or role
            $user = User::where('name', 'LIKE', "%{$suggested}%")
                ->orWhere('role', 'LIKE', "%{$suggested}%")
                ->first();

            $task = Task::create([
                'title' => $title,
                'description' => $description,
                'note_id' => $note->id,
                'assigned_to' => $user?->id,
                'status' => 'pending',
            ]);

            $createdTasks[] = [
                'task' => $task,
                'assigned_user' => $user,
            ];
        }

        return redirect()->route('notes.show', $note->id)
            ->with('success', 'Note processed and tasks created!');
    }

    public function show(Note $note)
    {
        $note->load('tasks.assignedUser');
        return view('notes.show', compact('note'));
    }
}