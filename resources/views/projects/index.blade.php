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
                        {{ __('Projects Management') }}
                    </h2>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('locale.switch', 'ar') }}"
                   style="{{ app()->getLocale() === 'ar' ? 'background-color: #4f46e5; color: #ffffff; border: 1px solid #818cf8;' : 'background-color: rgba(255, 255, 255, 0.06); color: #cbd5e1; border: 1px solid #374151;' }}"
                   class="px-3 py-1.5 text-xs font-bold rounded-xl transition hover:opacity-95">
                    {{ __('Arabic') }}
                </a>
                <a href="{{ route('locale.switch', 'en') }}"
                   style="{{ app()->getLocale() === 'en' ? 'background-color: #4f46e5; color: #ffffff; border: 1px solid #818cf8;' : 'background-color: rgba(255, 255, 255, 0.06); color: #cbd5e1; border: 1px solid #374151;' }}"
                   class="px-3 py-1.5 text-xs font-bold rounded-xl transition hover:opacity-95">
                    {{ __('English') }}
                </a>
                <a href="{{ route('projects.create') }}"
                   style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                   class="inline-flex items-center gap-1.5 px-4 py-2 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>{{ __('Add Project') }}</span>
                </a>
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
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl shadow-2xl overflow-hidden">
                <div style="background-color: #1f2937; border-bottom: 1px solid #374151;" class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span style="background-color: #818cf8;" class="w-2.5 h-2.5 rounded-full"></span>
                        <h3 class="font-bold text-white text-sm">{{ __('Projects List') }}</h3>
                    </div>
                    @if (! $projects->isEmpty())
                        <span style="color: #a5b4fc; background-color: rgba(99, 102, 241, 0.16); border: 1px solid rgba(129, 140, 248, 0.28);"
                              class="px-3 py-0.5 rounded-full text-xs font-bold">
                            {{ method_exists($projects, 'total') ? $projects->total() : $projects->count() }}
                        </span>
                    @endif
                </div>

                @if ($projects->isEmpty())
                    <p style="color: #9ca3af;" class="text-center py-10 text-xs">{{ __('No projects found yet.') }}</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-start">
                            <thead style="background-color: rgba(31, 41, 55, 0.65); color: #cbd5e1; border-bottom: 1px solid #1f2937;">
                                <tr>
                                    <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Title') }}</th>
                                    <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Tasks Count') }}</th>
                                    <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Created By') }}</th>
                                    <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Due Date') }}</th>
                                    <th class="px-5 py-3.5 text-end font-bold text-xs uppercase tracking-wider">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody style="border-color: #1f2937;" class="divide-y">
                                @foreach ($projects as $project)
                                    @php
                                        $statusLabel = match($project->status) {
                                            'pending' => __('Pending'),
                                            'in_progress' => __('In Progress'),
                                            'completed' => __('Completed'),
                                            default => $project->status,
                                        };
                                    @endphp
                                    <tr style="border-color: #1f2937;" class="hover:bg-white/5 transition">
                                        <td class="px-5 py-4 font-bold text-white">
                                            <a href="{{ route('projects.show', $project) }}"
                                               style="color: #e0e7ff;"
                                               class="hover:text-indigo-300 transition inline-flex items-center gap-2">
                                                <span>{{ $project->title }}</span>
                                            </a>
                                        </td>

                                        <td class="px-5 py-4">
                                            @if ($project->status === 'completed')
                                                <span style="background-color: rgba(16, 185, 129, 0.2); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35);"
                                                      class="px-3 py-1 text-xs font-bold rounded-full">
                                                    {{ $statusLabel }}
                                                </span>
                                            @elseif ($project->status === 'in_progress')
                                                <span style="background-color: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35);"
                                                      class="px-3 py-1 text-xs font-bold rounded-full">
                                                    {{ $statusLabel }}
                                                </span>
                                            @else
                                                <span style="background-color: #374151; color: #e5e7eb; border: 1px solid #4b5563;"
                                                      class="px-3 py-1 text-xs font-bold rounded-full">
                                                    {{ $statusLabel }}
                                                </span>
                                            @endif
                                        </td>

                                        <td style="color: #a5b4fc;" class="px-5 py-4 text-xs font-bold">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                                </svg>
                                                {{ $project->tasks_count }}
                                            </span>
                                        </td>

                                        <td style="color: #e5e7eb;" class="px-5 py-4 text-xs font-medium">
                                            {{ $project->creator?->name ?? '-' }}
                                        </td>

                                        <td style="color: #cbd5e1;" class="px-5 py-4 text-xs font-medium">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $project->due_date?->format('Y-m-d') ?? '-' }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4 text-end">
                                            <div class="inline-flex items-center gap-2">
                                                <a href="{{ route('projects.show', $project) }}"
                                                   style="background-color: rgba(99, 102, 241, 0.16); color: #c7d2fe; border: 1px solid rgba(129, 140, 248, 0.3);"
                                                   class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold rounded-xl hover:bg-indigo-500/25 transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span>{{ __('View') }}</span>
                                                </a>

                                                <a href="{{ route('projects.edit', $project) }}"
                                                   style="background-color: rgba(245, 158, 11, 0.16); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.35);"
                                                   class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold rounded-xl hover:bg-amber-500/25 transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    <span>{{ __('Edit') }}</span>
                                                </a>

                                                <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                                      onsubmit="return confirm('{{ __('Are you sure you want to delete this project?') }}');">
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
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if (method_exists($projects, 'hasPages') && $projects->hasPages())
                        <div style="background-color: #1f2937; border-top: 1px solid #374151;" class="px-6 py-3.5">
                            {{ $projects->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>