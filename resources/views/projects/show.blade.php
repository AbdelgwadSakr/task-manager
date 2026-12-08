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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                </div>
                <div>
                    <h2 style="color: #f8fafc;" class="font-bold text-xl leading-tight">
                        {{ __('Project Details') }}: {{ $project->title }}
                    </h2>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('projects.edit', $project) }}"
                   style="background-color: rgba(245, 158, 11, 0.16); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.35);"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold hover:bg-amber-500/25 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>{{ __('Edit') }}</span>
                </a>

                <a href="{{ route('projects.index') }}"
                   style="background-color: rgba(255, 255, 255, 0.08); color: #e2e8f0; border: 1px solid rgba(165, 180, 252, 0.25);"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-white/15 transition">
                    <svg class="w-4 h-4 text-indigo-300 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>{{ __('Back to Projects') }}</span>
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $projectStatusLabel = match($project->status) {
            'pending' => __('Pending'),
            'in_progress' => __('In Progress'),
            'completed' => __('Completed'),
            default => $project->status,
        };
    @endphp

    <div style="background: linear-gradient(180deg, #0f172a 0%, #111827 60%, #0f172a 100%); color: #f8fafc; min-height: 100vh;" class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Project Details Card -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl p-6 sm:p-7 shadow-2xl space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span style="background-color: #818cf8;" class="w-2.5 h-2.5 rounded-full"></span>
                        <h3 class="text-base font-bold text-white">{{ $project->title }}</h3>
                    </div>

                    @if ($project->status === 'completed')
                        <span style="background-color: rgba(16, 185, 129, 0.2); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35);"
                              class="px-3 py-1 text-xs font-bold rounded-full">
                            {{ $projectStatusLabel }}
                        </span>
                    @elseif ($project->status === 'in_progress')
                        <span style="background-color: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35);"
                              class="px-3 py-1 text-xs font-bold rounded-full">
                            {{ $projectStatusLabel }}
                        </span>
                    @else
                        <span style="background-color: #374151; color: #e5e7eb; border: 1px solid #4b5563;"
                              class="px-3 py-1 text-xs font-bold rounded-full">
                            {{ $projectStatusLabel }}
                        </span>
                    @endif
                </div>

                <p style="color: #cbd5e1;" class="text-sm leading-relaxed">
                    {{ $project->description ?: '-' }}
                </p>

                <div style="border-top: 1px solid #1f2937; color: #cbd5e1;"
                     class="text-xs sm:text-sm flex flex-wrap gap-6 pt-4">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <strong style="color: #94a3b8;">{{ __('Created By') }}:</strong>
                        <span class="font-semibold text-white">{{ $project->creator?->name ?? '-' }}</span>
                    </span>

                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <strong style="color: #94a3b8;">{{ __('Start Date') }}:</strong>
                        <span class="font-semibold text-white">{{ $project->start_date?->format('Y-m-d') ?? '-' }}</span>
                    </span>

                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <strong style="color: #94a3b8;">{{ __('Due Date') }}:</strong>
                        <span class="font-semibold text-white">{{ $project->due_date?->format('Y-m-d') ?? '-' }}</span>
                    </span>
                </div>
            </div>

            <!-- Project Tasks Card -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl p-6 sm:p-7 shadow-2xl space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4" />
                        </svg>
                        <h3 class="text-base font-bold text-white">{{ __('Project Tasks') }}</h3>
                    </div>
                    <span style="color: #a5b4fc; background-color: rgba(99, 102, 241, 0.16); border: 1px solid rgba(129, 140, 248, 0.28);"
                          class="px-3 py-0.5 rounded-full text-xs font-bold">
                        {{ $project->tasks->count() }}
                    </span>
                </div>

                @if ($project->tasks->isEmpty())
                    <p style="color: #9ca3af;" class="text-sm py-4 text-center">{{ __('No tasks in this project yet.') }}</p>
                @else
                    <ul style="border-color: #1f2937;" class="divide-y">
                        @foreach ($project->tasks as $task)
                            @php
                                $taskStatusLabel = match($task->status) {
                                    'pending' => __('Pending'),
                                    'in_progress' => __('In Progress'),
                                    'completed' => __('Completed'),
                                    default => str_replace('_', ' ', ucfirst($task->status)),
                                };
                            @endphp
                            <li style="border-color: #1f2937;" class="py-3.5 flex flex-wrap items-center justify-between gap-3 text-sm">
                                <a href="{{ route('tasks.show', $task) }}"
                                   style="color: #e0e7ff;"
                                   class="font-bold hover:text-indigo-300 transition">
                                    {{ $task->title }}
                                </a>

                                <div class="flex items-center gap-3 text-xs">
                                    <span style="color: #cbd5e1;">
                                        <strong style="color: #94a3b8;">{{ __('Assigned To') }}:</strong>
                                        {{ $task->assignee?->name ?? __('Unassigned') }}
                                    </span>

                                    @if ($task->status === 'completed')
                                        <span style="background-color: rgba(16, 185, 129, 0.2); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35);"
                                              class="px-3 py-1 font-bold rounded-full">
                                            {{ $taskStatusLabel }}
                                        </span>
                                    @elseif ($task->status === 'in_progress')
                                        <span style="background-color: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35);"
                                              class="px-3 py-1 font-bold rounded-full">
                                            {{ $taskStatusLabel }}
                                        </span>
                                    @else
                                        <span style="background-color: #374151; color: #e5e7eb; border: 1px solid #4b5563;"
                                              class="px-3 py-1 font-bold rounded-full">
                                            {{ $taskStatusLabel }}
                                        </span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>