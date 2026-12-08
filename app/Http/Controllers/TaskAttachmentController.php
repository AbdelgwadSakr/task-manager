<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskAttachment;
use App\Models\User;
use App\Notifications\TaskNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaskAttachmentController extends Controller
{
    public function store(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTaskAccess($task);

        $validated = $request->validate([
            'attachment' => [
                'required',
                'file',
                'max:20480', // 20MB بالكيلوبايت (20 * 1024)
                'mimes:pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx,zip',
            ],
        ]);

        $file = $validated['attachment'];
        $originalName = $file->getClientOriginalName();

        // تخزين الملف في مجلد خاص بكل مهمة داخل storage/app/public/task-attachments/{task_id}
        $path = $file->store("task-attachments/{$task->id}", 'public');

        TaskAttachment::create([
            'task_id' => $task->id,
            'uploaded_by' => Auth::id(),
            'file_path' => $path,
            'original_name' => $originalName,
        ]);

        $recipients = User::role('admin')->get();

        if ($task->assignee) {
            $recipients->push($task->assignee);
        }

        $recipients = $recipients
            ->unique('id')
            ->reject(fn (User $user) => $user->id === Auth::id());

        foreach ($recipients as $recipient) {
            $recipient->notify(new TaskNotification(
                task: $task,
                type: 'attachment_uploaded',
                actorName: Auth::user()->name,
                extra: $originalName
            ));
        }

        return redirect()
            ->back()
            ->with('success', 'File uploaded successfully.');
    }

    public function download(TaskAttachment $attachment): StreamedResponse
    {
        $this->authorizeTaskAccess($attachment->task);

        if (! Storage::disk('public')->exists($attachment->file_path)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $attachment->file_path,
            $attachment->original_name
        );
    }

    public function destroy(TaskAttachment $attachment): RedirectResponse
    {
        $this->authorizeAttachmentDeletion($attachment);

        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $attachment->delete();

        return redirect()
            ->back()
            ->with('success', 'File deleted successfully.');
    }

    private function authorizeTaskAccess(Task $task): void
    {
        $user = Auth::user();

        if (! $user->hasRole('admin') && $task->assigned_to !== $user->id) {
            abort(403);
        }
    }

    private function authorizeAttachmentDeletion(TaskAttachment $attachment): void
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return;
        }

        $isAssignedToTask = $attachment->task->assigned_to === $user->id;
        $isUploader = $attachment->uploaded_by === $user->id;

        if (! ($isAssignedToTask && $isUploader)) {
            abort(403);
        }
    }
}