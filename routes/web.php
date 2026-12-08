<?php

use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskAttachmentController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'], true)) {
        session()->put('locale', $locale);
    }

    return redirect()->back();
})->name('locale.switch');

Route::get('/dashboard', function () {
    $user = auth()->user();
    $isAdmin = $user->hasRole('admin');
    $now = now()->toDateString();

    if ($isAdmin) {
        $stats = [
            'projects_count' => Project::count(),
            'tasks_count' => Task::count(),
            'completed_count' => Task::where('status', 'completed')->count(),
            'overdue_count' => Task::where('status', '!=', 'completed')
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', $now)
                ->count(),
        ];

        $recentTasks = Task::with(['project', 'assignee'])
            ->latest()
            ->take(6)
            ->get();
    } else {
        $assignedQuery = Task::where('assigned_to', $user->id);

        $stats = [
            'assigned_count' => (clone $assignedQuery)->count(),
            'in_progress_count' => (clone $assignedQuery)->where('status', 'in_progress')->count(),
            'completed_count' => (clone $assignedQuery)->where('status', 'completed')->count(),
            'unread_notifications' => $user->unreadNotifications()->count(),
        ];

        $recentTasks = Task::with(['project'])
            ->where('assigned_to', $user->id)
            ->latest()
            ->take(6)
            ->get();
    }

    return view('dashboard', compact('isAdmin', 'stats', 'recentTasks'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // إدارة أدوار المستخدمين للمدير فقط
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserRoleController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserRoleController::class, 'updateRole'])->name('users.role.update');
    });

    // إدارة المشاريع للمدير فقط
    Route::middleware(['role:admin', 'permission:manage projects'])->group(function () {
        Route::resource('projects', ProjectController::class);
    });

    // راوتات المهام الثابتة (تُكتب قبل الراوتات الديناميكية مثل {task})
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

    Route::middleware(['role:admin', 'permission:manage tasks'])->group(function () {
        Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    });

    // راوتات مهمة محددة حسب المعرّف {task}
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');

    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])
        ->middleware('permission:update task status')
        ->name('tasks.status');

    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->middleware(['role:admin', 'permission:manage tasks'])
        ->name('tasks.destroy');

    // تعليقات ومتابعة المهمة
    Route::post('/tasks/{task}/comments', [TaskCommentController::class, 'store'])
        ->name('tasks.comments.store');

    Route::patch('/comments/{comment}', [TaskCommentController::class, 'update'])
        ->name('comments.update');

    Route::delete('/comments/{comment}', [TaskCommentController::class, 'destroy'])
        ->name('comments.destroy');

    // مرفقات المهام (رفع - تحميل - حذف)
    Route::post('/tasks/{task}/attachments', [TaskAttachmentController::class, 'store'])
        ->middleware('permission:upload task attachments')
        ->name('tasks.attachments.store');

    Route::get('/attachments/{attachment}/download', [TaskAttachmentController::class, 'download'])
        ->name('attachments.download');

    Route::delete('/attachments/{attachment}', [TaskAttachmentController::class, 'destroy'])
        ->name('attachments.destroy');

    // قراءة إشعار واحد والانتقال للمهمة إن كانت لا تزال موجودة
    Route::get('/notifications/{notification}/read', function (DatabaseNotification $notification) {
        abort_unless($notification->notifiable_id === auth()->id(), 403);

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $taskId = $notification->data['task_id'] ?? null;

        if ($taskId && Task::whereKey($taskId)->exists()) {
            return redirect()->route('tasks.show', $taskId);
        }

        return redirect()
            ->route('tasks.index')
            ->with('info', __('This task is no longer available.'));
    })->name('notifications.read');

    // تعليم كل الإشعارات كمقروءة
    Route::post('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();

        return redirect()->back()->with('success', 'All notifications marked as read.');
    })->name('notifications.readAll');
});

require __DIR__.'/auth.php';