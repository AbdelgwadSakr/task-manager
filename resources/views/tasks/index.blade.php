<x-app-layout>
    <style>
        /* توحيد خلفية جزء الهيدر مع بقية الصفحات الداكنة */
        header.bg-white.shadow {
            background: linear-gradient(90deg, #0f172a 0%, #1e1b4b 55%, #0f172a 100%) !important;
            border-bottom: 1px solid rgba(165, 180, 252, 0.16) !important;
            box-shadow: none !important;
        }
    </style>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div style="background: linear-gradient(135deg, #4338ca, #2563eb);"
                     class="w-10 h-10 rounded-xl text-white flex items-center justify-center shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <h2 style="color: #f8fafc;" class="font-bold text-xl leading-tight">
                        {{ __('Tasks') }}
                    </h2>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                @role('admin')
                    <a href="{{ route('tasks.create') }}"
                       style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                       class="inline-flex items-center gap-2 px-4 py-2.5 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>{{ __('Create Task') }}</span>
                    </a>
                @endrole
            </div>
        </div>
    </x-slot>

    <div style="background: linear-gradient(180deg, #0f172a 0%, #111827 60%, #0f172a 100%); color: #f8fafc; min-height: 100vh;" class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div style="background-color: rgba(16, 185, 129, 0.16); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35);"
                     class="p-4 rounded-2xl text-sm font-medium flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ __(session('success')) }}</span>
                </div>
            @endif

            @if (session('info'))
                <div style="background-color: rgba(59, 130, 246, 0.16); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35);"
                     class="p-4 rounded-2xl text-sm font-medium flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ __(session('info')) }}</span>
                </div>
            @endif

            <!-- Search & Filters Card -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl p-6 shadow-2xl">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <h3 class="text-sm font-bold text-white">{{ __('Filter Tasks') }}</h3>
                </div>

                <form method="GET" action="{{ route('tasks.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div>
                        <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                            {{ __('Search') }}
                        </label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="{{ __('Title or description...') }}"
                               style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                               class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                            {{ __('Status') }}
                        </label>
                        <select name="status"
                                style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">{{ __('All Statuses') }}</option>
                            <option value="pending" @selected(request('status') === 'pending')>{{ __('Pending') }}</option>
                            <option value="in_progress" @selected(request('status') === 'in_progress')>{{ __('In Progress') }}</option>
                            <option value="completed" @selected(request('status') === 'completed')>{{ __('Completed') }}</option>
                        </select>
                    </div>

                    <div>
                        <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                            {{ __('Priority') }}
                        </label>
                        <select name="priority"
                                style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">{{ __('All Priorities') }}</option>
                            <option value="low" @selected(request('priority') === 'low')>{{ __('Low') }}</option>
                            <option value="medium" @selected(request('priority') === 'medium')>{{ __('Medium') }}</option>
                            <option value="high" @selected(request('priority') === 'high')>{{ __('High') }}</option>
                        </select>
                    </div>

                    @if ($isAdmin)
                        <div>
                            <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                                {{ __('Project') }}
                            </label>
                            <select name="project_id"
                                    style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                    class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">{{ __('All Projects') }}</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}" @selected(request('project_id') == $project->id)>
                                        {{ $project->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                                {{ __('Assigned To') }}
                            </label>
                            <select name="assigned_to"
                                    style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                    class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">{{ __('All Employees') }}</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" @selected(request('assigned_to') == $employee->id)>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="{{ $isAdmin ? 'lg:col-span-5' : 'lg:col-span-2' }} flex items-center justify-end gap-2.5 pt-2">
                        <a href="{{ route('tasks.index') }}"
                           style="background-color: rgba(255, 255, 255, 0.06); color: #e2e8f0; border: 1px solid #374151;"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-white/10 transition">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>{{ __('Reset') }}</span>
                        </a>

                        <button type="submit"
                                style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span>{{ __('Filter') }}</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tasks Table Card -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl shadow-2xl overflow-hidden">
                <div style="background-color: #1f2937; border-bottom: 1px solid #374151;" class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span style="background-color: #818cf8;" class="w-2.5 h-2.5 rounded-full"></span>
                        <h3 class="font-bold text-white text-sm">{{ __('Tasks List') }}</h3>
                    </div>
                    <span style="color: #a5b4fc; background-color: rgba(99, 102, 241, 0.16); border: 1px solid rgba(129, 140, 248, 0.28);"
                          class="px-3 py-0.5 rounded-full text-xs font-bold">
                        {{ $tasks->total() }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead style="background-color: rgba(31, 41, 55, 0.65); color: #cbd5e1; border-bottom: 1px solid #1f2937;">
                            <tr>
                                <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Title') }}</th>
                                <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Project') }}</th>
                                @if ($isAdmin)
                                    <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Assigned To') }}</th>
                                @endif
                                <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Priority') }}</th>
                                <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Status') }}</th>
                                <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Due Date') }}</th>
                                <th class="px-5 py-3.5 text-end font-bold text-xs uppercase tracking-wider">{{ __('Actions') }}</th>
                            </tr>
                        </thead>

                        <tbody style="border-color: #1f2937;" class="divide-y">
                            @forelse ($tasks as $task)
                                @php
                                    $isOverdue = $task->due_date
                                        && $task->status !== 'completed'
                                        && \Illuminate\Support\Carbon::parse($task->due_date)->isPast();
                                @endphp

                                <tr style="border-color: #1f2937; {{ $isOverdue ? 'background-color: rgba(225, 29, 72, 0.05);' : '' }}"
                                    class="hover:bg-white/5 transition">
                                    <td class="px-5 py-4 font-bold text-white">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('tasks.show', $task) }}"
                                               style="color: #e0e7ff;"
                                               class="hover:text-indigo-300 transition inline-flex items-center gap-2">
                                                <span>{{ $task->title }}</span>
                                            </a>

                                            @if ($isOverdue)
                                                <span style="background-color: rgba(225, 29, 72, 0.25); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.5);"
                                                      class="inline-flex items-center gap-1 px-2.5 py-0.5 text-xs font-extrabold rounded-full">
                                                    <span style="background-color: #fb7185;" class="w-1.5 h-1.5 rounded-full"></span>
                                                    {{ __('Overdue') }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td style="color: #a5b4fc;" class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                                            <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                            </svg>
                                            {{ $task->project?->title ?? '-' }}
                                        </span>
                                    </td>

                                    @if ($isAdmin)
                                        <td style="color: #e5e7eb;" class="px-5 py-4 text-xs font-medium">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                {{ $task->assignee?->name ?? __('Unassigned') }}
                                            </span>
                                        </td>
                                    @endif

                                    <td class="px-5 py-4">
                                        @if ($task->priority === 'high')
                                            <span style="background-color: rgba(244, 63, 94, 0.2); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.35);"
                                                  class="px-3 py-1 text-xs font-bold rounded-full">
                                                {{ __(ucfirst($task->priority)) }}
                                            </span>
                                        @elseif ($task->priority === 'medium')
                                            <span style="background-color: rgba(245, 158, 11, 0.2); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.35);"
                                                  class="px-3 py-1 text-xs font-bold rounded-full">
                                                {{ __(ucfirst($task->priority)) }}
                                            </span>
                                        @else
                                            <span style="background-color: rgba(16, 185, 129, 0.2); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35);"
                                                  class="px-3 py-1 text-xs font-bold rounded-full">
                                                {{ __(ucfirst($task->priority)) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($task->status === 'completed')
                                            <span style="background-color: rgba(16, 185, 129, 0.2); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35);"
                                                  class="px-3 py-1 text-xs font-bold rounded-full">
                                                {{ __(str_replace('_', ' ', ucfirst($task->status))) }}
                                            </span>
                                        @elseif ($task->status === 'in_progress')
                                            <span style="background-color: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35);"
                                                  class="px-3 py-1 text-xs font-bold rounded-full">
                                                {{ __(str_replace('_', ' ', ucfirst($task->status))) }}
                                            </span>
                                        @else
                                            <span style="background-color: #374151; color: #e5e7eb; border: 1px solid #4b5563;"
                                                  class="px-3 py-1 text-xs font-bold rounded-full">
                                                {{ __(str_replace('_', ' ', ucfirst($task->status))) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td style="{{ $isOverdue ? 'color: #fda4af; font-weight: 700;' : 'color: #cbd5e1;' }}"
                                        class="px-5 py-4 text-xs font-medium">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="w-4 h-4 {{ $isOverdue ? 'text-rose-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ $task->due_date ? \Illuminate\Support\Carbon::parse($task->due_date)->format('Y-m-d') : '-' }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-end">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('tasks.show', $task) }}"
                                               style="background-color: rgba(99, 102, 241, 0.16); color: #c7d2fe; border: 1px solid rgba(129, 140, 248, 0.3);"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold rounded-xl hover:bg-indigo-500/25 transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                <span>{{ __('View') }}</span>
                                            </a>

                                            @role('admin')
                                                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                                      onsubmit="return confirm('{{ __('Are you sure you want to delete this task?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            style="background-color: rgba(225, 29, 72, 0.18); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.35);"
                                                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold rounded-xl hover:bg-rose-600/30 transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                        <span>{{ __('Delete') }}</span>
                                                    </button>
                                                </form>
                                            @endrole
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 7 : 6 }}" class="px-5 py-12 text-center">
                                        <div class="space-y-2">
                                            <div style="background-color: rgba(99, 102, 241, 0.12); color: #a5b4fc; border: 1px solid rgba(129, 140, 248, 0.25);"
                                                 class="w-11 h-11 mx-auto rounded-2xl flex items-center justify-center">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                                                </svg>
                                            </div>
                                            <p class="text-sm font-bold text-white">{{ __('No tasks found.') }}</p>
                                            <p style="color: #9ca3af;" class="text-xs">
                                                {{ __('Try adjusting your filters or create a new task.') }}
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($tasks->hasPages())
                    <div style="background-color: #1f2937; border-top: 1px solid #374151;" class="px-6 py-3.5">
                        {{ $tasks->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>