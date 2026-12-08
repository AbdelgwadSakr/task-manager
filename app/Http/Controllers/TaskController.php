<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');

        $query = Task::with(['project', 'assignee', 'creator'])->latest();

        // لو مش مدير، يشوف مهامه المسندة ليه فقط
        if (! $isAdmin) {
            $query->where('assigned_to', $user->id);
        }

        // فلترة حسب الحالة (status)
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        // فلترة حسب الأولوية (priority)
        if ($request->filled('priority')) {
            $query->where('priority', $request->string('priority'));
        }

        // فلترة حسب المشروع (للمدير فقط)
        if ($isAdmin && $request->filled('project_id')) {
            $query->where('project_id', $request->integer('project_id'));
        }

        // فلترة حسب الموظف (للمدير فقط)
        if ($isAdmin && $request->filled('assigned_to')) {
            $query->where('assigned_to', $request->integer('assigned_to'));
        }

        // بحث في العنوان أو الوصف
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tasks = $query->paginate(10)->withQueryString();

        $projects = $isAdmin ? Project::orderBy('title')->get() : collect();
        $employees = $isAdmin
            ? User::role('employee')->orderBy('name')->get()
            : collect();

        return view('tasks.index', compact('tasks', 'projects', 'employees', 'isAdmin'));
    }

    public function create(): View
    {
        $projects = Project::orderBy('title')->get();
        $employees = User::role('employee')->orderBy('name')->get();

        return view('tasks.create', compact('projects', 'employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['required', 'date'],
        ]);

        $task = Task::create([
            ...$validated,
            'status' => 'pending',
            'created_by' => Auth::id(),
        ]);

        if ($task->assigned_to) {
            $assignee = User::find($task->assigned_to);
            if ($assignee && $assignee->id !== Auth::id()) {
                $assignee->notify(new TaskNotification(
                    task: $task,
                    type: 'assigned',
                    actorName: Auth::user()->name
                ));
            }
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'تم إضافة المهمة بنجاح.');
    }

    public function show(Task $task): View
    {
        $this->authorizeTaskAccess($task);

        $task->load(['project', 'assignee', 'creator', 'attachments.uploader', 'comments.user']);

        return view('tasks.show', compact('task'));
    }

    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTaskAccess($task);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task->update([
            'status' => $validated['status'],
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
                type: 'status_updated',
                actorName: Auth::user()->name,
                extra: $validated['status']
            ));
        }

        return redirect()
            ->back()
            ->with('success', 'تم تحديث حالة المهمة بنجاح.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        // حذف ملفات المرفقات من التخزين إن وجدت
        foreach ($task->attachments as $attachment) {
            if ($attachment->file_path && Storage::disk('public')->exists($attachment->file_path)) {
                Storage::disk('public')->delete($attachment->file_path);
            }
        }

        // حذف الإشعارات المرتبطة بهذه المهمة
        DatabaseNotification::where('data->task_id', $task->id)->delete();

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'تم حذف المهمة بنجاح.');
    }

    private function authorizeTaskAccess(Task $task): void
    {
        $user = Auth::user();

        if (! $user->hasRole('admin') && $task->assigned_to !== $user->id) {
            abort(403);
        }
    }
}