<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use App\Notifications\TaskNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskCommentController extends Controller
{
    public function store(Request $request, Task $task): RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasRole('admin') && $task->assigned_to !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $task->comments()->create([
            'user_id' => $user->id,
            'body' => trim($validated['body']),
        ]);

        $this->notifyTaskParticipants($task, $user, 'comment_added');

        return back()->with('success', 'Comment added successfully.');
    }

    public function update(Request $request, TaskComment $comment): RedirectResponse
    {
        $this->authorizeCommentAccess($request, $comment);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update([
            'body' => trim($validated['body']),
        ]);

        $this->notifyTaskParticipants($comment->task, $request->user(), 'comment_updated');

        return back()->with('success', 'Comment updated successfully.');
    }

    public function destroy(Request $request, TaskComment $comment): RedirectResponse
    {
        $this->authorizeCommentAccess($request, $comment);

        $task = $comment->task;
        $comment->delete();

        if ($task) {
            $this->notifyTaskParticipants($task, $request->user(), 'comment_deleted');
        }

        return back()->with('success', 'Comment deleted successfully.');
    }

    private function authorizeCommentAccess(Request $request, TaskComment $comment): void
    {
        $user = $request->user();

        if (! $user->hasRole('admin') && $comment->user_id !== $user->id) {
            abort(403);
        }
    }

    private function notifyTaskParticipants(Task $task, User $actor, string $type): void
    {
        $recipients = User::role('admin')->get();

        if ($task->assignee) {
            $recipients->push($task->assignee);
        }

        $recipients = $recipients
            ->unique('id')
            ->reject(fn (User $recipient) => $recipient->id === $actor->id);

        foreach ($recipients as $recipient) {
            $recipient->notify(new TaskNotification(
                task: $task,
                type: $type,
                actorName: $actor->name
            ));
        }
    }
}