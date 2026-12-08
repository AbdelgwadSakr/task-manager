<x-app-layout>
    <style>
        /* توحيد خلفية جزء الهيدر مع بقية الداش بورد */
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </div>
                <div>
                    <h2 style="color: #f8fafc;" class="font-bold text-xl leading-tight">
                        {{ __('Dashboard') }}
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

                <a href="{{ route('tasks.index') }}"
                   style="background-color: rgba(255, 255, 255, 0.08); color: #ffffff; border: 1px solid rgba(165, 180, 252, 0.25);"
                   class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl shadow hover:bg-white/15 transition">
                    <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                    </svg>
                    <span>{{ __('View All Tasks') }}</span>
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $totalTasksCount = $isAdmin ? (int) ($stats['tasks_count'] ?? 0) : (int) ($stats['assigned_count'] ?? 0);
        $completedRef = (int) ($stats['completed_count'] ?? 0);
        $completionPercent = $totalTasksCount > 0
            ? min(100, max(0, (int) round(($completedRef / $totalTasksCount) * 100)))
            : 0;
        $barMinWidth = $completionPercent > 0 ? '8px' : '0px';
    @endphp

    <div style="background: linear-gradient(180deg, #0f172a 0%, #111827 60%, #0f172a 100%); color: #f8fafc; min-height: 100vh;" class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Hero Card -->
            <div style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 55%, #3730a3 100%); border: 1px solid rgba(165, 180, 252, 0.22);"
                 class="rounded-3xl p-6 sm:p-8 shadow-2xl text-white">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div class="space-y-3 max-w-2xl">
                        <span style="background-color: rgba(224, 231, 255, 0.14); color: #e0e7ff; border: 1px solid rgba(199, 210, 254, 0.3);"
                              class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-semibold">
                            <span style="background-color: #818cf8;" class="w-2 h-2 rounded-full"></span>
                            {{ $isAdmin ? __('Admin Workspace') : __('Employee Workspace') }}
                        </span>

                        <h3 class="text-2xl sm:text-3xl font-extrabold text-white">
                            {{ __('Welcome back') }}, {{ Auth::user()->name }}!
                        </h3>

                        <p style="color: #c7d2fe;" class="text-sm leading-relaxed">
                            {{ $isAdmin
                                ? __('Monitor project progress, track deadlines, and assign new tasks effortlessly.')
                                : __('Stay on top of your assigned tasks, update statuses, and manage attachments in one place.') }}
                        </p>
                    </div>

                    <!-- Completion Rate Card -->
                    <div style="background-color: rgba(15, 23, 42, 0.55); border: 1px solid rgba(165, 180, 252, 0.22);"
                         class="rounded-2xl p-5 min-w-[260px]">
                        <div class="flex items-center justify-between text-xs mb-2.5">
                            <span style="color: #cbd5e1;" class="font-semibold">{{ __('Completion Rate') }}</span>
                            <span style="color: #6ee7b7;" class="font-extrabold text-base">{{ $completionPercent }}%</span>
                        </div>

                        <div style="background-color: rgba(255, 255, 255, 0.14);" class="w-full h-3 rounded-full overflow-hidden">
                            <div style="width: {{ $completionPercent }}%; min-width: {{ $barMinWidth }}; background-color: #10b981; height: 100%; border-radius: 9999px; transition: width 0.4s ease;"></div>
                        </div>

                        <p style="color: #cbd5e1;" class="text-xs mt-3 flex items-center justify-between">
                            <span>{{ __('Completed') }}</span>
                            <span style="color: #6ee7b7;" class="font-bold">{{ $completedRef }} / {{ $totalTasksCount }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Colored Stat Cards -->
            @if ($isAdmin)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div style="background: linear-gradient(135deg, #2563eb, #1d4ed8); border: 1px solid rgba(255,255,255,0.15);"
                         class="rounded-2xl p-5 text-white shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p style="color: #dbeafe;" class="text-xs font-bold uppercase tracking-wider">{{ __('Total Projects') }}</p>
                                <p class="text-3xl font-black text-white mt-2">{{ $stats['projects_count'] }}</p>
                            </div>
                            <div style="background-color: rgba(255,255,255,0.16);" class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div style="background: linear-gradient(135deg, #4f46e5, #4338ca); border: 1px solid rgba(255,255,255,0.15);"
                         class="rounded-2xl p-5 text-white shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p style="color: #e0e7ff;" class="text-xs font-bold uppercase tracking-wider">{{ __('Total Tasks') }}</p>
                                <p class="text-3xl font-black text-white mt-2">{{ $stats['tasks_count'] }}</p>
                            </div>
                            <div style="background-color: rgba(255,255,255,0.16);" class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div style="background: linear-gradient(135deg, #059669, #047857); border: 1px solid rgba(255,255,255,0.15);"
                         class="rounded-2xl p-5 text-white shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p style="color: #d1fae5;" class="text-xs font-bold uppercase tracking-wider">{{ __('Completed Tasks') }}</p>
                                <p class="text-3xl font-black text-white mt-2">{{ $stats['completed_count'] }}</p>
                            </div>
                            <div style="background-color: rgba(255,255,255,0.16);" class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div style="background: linear-gradient(135deg, #e11d48, #be123c); border: 1px solid rgba(255,255,255,0.15);"
                         class="rounded-2xl p-5 text-white shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p style="color: #ffe4e6;" class="text-xs font-bold uppercase tracking-wider">{{ __('Overdue Tasks') }}</p>
                                <p class="text-3xl font-black text-white mt-2">{{ $stats['overdue_count'] }}</p>
                            </div>
                            <div style="background-color: rgba(255,255,255,0.16);" class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div style="background: linear-gradient(135deg, #4f46e5, #4338ca); border: 1px solid rgba(255,255,255,0.15);"
                         class="rounded-2xl p-5 text-white shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p style="color: #e0e7ff;" class="text-xs font-bold uppercase tracking-wider">{{ __('My Tasks') }}</p>
                                <p class="text-3xl font-black text-white mt-2">{{ $stats['assigned_count'] }}</p>
                            </div>
                            <div style="background-color: rgba(255,255,255,0.16);" class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div style="background: linear-gradient(135deg, #2563eb, #1d4ed8); border: 1px solid rgba(255,255,255,0.15);"
                         class="rounded-2xl p-5 text-white shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p style="color: #dbeafe;" class="text-xs font-bold uppercase tracking-wider">{{ __('In Progress') }}</p>
                                <p class="text-3xl font-black text-white mt-2">{{ $stats['in_progress_count'] }}</p>
                            </div>
                            <div style="background-color: rgba(255,255,255,0.16);" class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div style="background: linear-gradient(135deg, #059669, #047857); border: 1px solid rgba(255,255,255,0.15);"
                         class="rounded-2xl p-5 text-white shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p style="color: #d1fae5;" class="text-xs font-bold uppercase tracking-wider">{{ __('Completed Tasks') }}</p>
                                <p class="text-3xl font-black text-white mt-2">{{ $stats['completed_count'] }}</p>
                            </div>
                            <div style="background-color: rgba(255,255,255,0.16);" class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div style="background: linear-gradient(135deg, #d97706, #b45309); border: 1px solid rgba(255,255,255,0.15);"
                         class="rounded-2xl p-5 text-white shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p style="color: #fef3c7;" class="text-xs font-bold uppercase tracking-wider">{{ __('Unread Notifications') }}</p>
                                <p class="text-3xl font-black text-white mt-2">{{ $stats['unread_notifications'] }}</p>
                            </div>
                            <div style="background-color: rgba(255,255,255,0.16);" class="w-12 h-12 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Recent Tasks -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl shadow-2xl overflow-hidden">
                <div style="background-color: #1f2937; border-bottom: 1px solid #374151;" class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span style="background-color: #818cf8;" class="w-2.5 h-2.5 rounded-full"></span>
                        <h3 class="font-bold text-white text-sm">
                            {{ $isAdmin ? __('Recent Tasks') : __('My Recent Tasks') }}
                        </h3>
                    </div>
                    <a href="{{ route('tasks.index') }}" style="color: #a5b4fc;" class="inline-flex items-center gap-1 text-xs font-bold hover:underline">
                        <span>{{ __('See all') }}</span>
                        <svg class="w-3.5 h-3.5 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div style="border-color: #1f2937;" class="divide-y">
                    @forelse ($recentTasks as $task)
                        @php
                            $isOverdue = $task->due_date
                                && $task->status !== 'completed'
                                && \Carbon\Carbon::parse($task->due_date)->isPast();
                        @endphp

                        <a href="{{ route('tasks.show', $task) }}"
                           style="border-color: #1f2937; {{ $isOverdue ? 'background-color: rgba(225, 29, 72, 0.05);' : '' }}"
                           class="px-6 py-4 flex flex-wrap items-center justify-between gap-3 hover:bg-white/5 transition">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-bold text-white">{{ $task->title }}</p>
                                    @if ($isOverdue)
                                        <span style="background-color: rgba(225, 29, 72, 0.25); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.5);"
                                              class="inline-flex items-center gap-1 px-2.5 py-0.5 text-xs font-extrabold rounded-full">
                                            <span style="background-color: #fb7185;" class="w-1.5 h-1.5 rounded-full"></span>
                                            {{ __('Overdue') }}
                                        </span>
                                    @endif
                                </div>

                                <div style="color: #9ca3af;" class="flex flex-wrap items-center gap-2 text-xs">
                                    <span style="color: #a5b4fc;" class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                        </svg>
                                        {{ $task->project?->title ?? '-' }}
                                    </span>

                                    @if ($isAdmin && $task->assignee)
                                        <span>•</span>
                                        <span style="color: #e5e7eb;" class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            {{ $task->assignee->name }}
                                        </span>
                                    @endif

                                    @if ($task->due_date)
                                        <span>•</span>
                                        <span style="{{ $isOverdue ? 'color: #fda4af; font-weight: 700;' : 'color: #9ca3af;' }}"
                                              class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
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
                            </div>
                        </a>
                    @empty
                        <div class="px-6 py-12 text-center space-y-2">
                            <div style="background-color: rgba(99, 102, 241, 0.12); color: #a5b4fc; border: 1px solid rgba(129, 140, 248, 0.25);"
                                 class="w-11 h-11 mx-auto rounded-2xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-white">{{ __('No recent tasks available.') }}</p>
                            <p style="color: #9ca3af;" class="text-xs">
                                {{ $isAdmin ? __('Create a new task to get started.') : __('New tasks assigned to you will appear here.') }}
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>