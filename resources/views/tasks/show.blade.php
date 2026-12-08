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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h2 style="color: #f8fafc;" class="font-bold text-xl leading-tight">
                        {{ __('Task Details') }}: {{ $task->title }}
                    </h2>
                </div>
            </div>

            <a href="{{ route('tasks.index') }}"
               style="background-color: rgba(255, 255, 255, 0.08); color: #e2e8f0; border: 1px solid rgba(165, 180, 252, 0.25);"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-white/15 transition">
                <svg class="w-4 h-4 text-indigo-300 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>{{ __('Back to Tasks') }}</span>
            </a>
        </div>
    </x-slot>

    <div style="background: linear-gradient(180deg, #0f172a 0%, #111827 60%, #0f172a 100%); color: #f8fafc; min-height: 100vh;" class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div style="background-color: rgba(16, 185, 129, 0.16); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35);"
                     class="p-4 rounded-2xl text-sm font-medium flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Task Main Details Card -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl p-6 sm:p-7 shadow-2xl space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span style="background-color: #818cf8;" class="w-2.5 h-2.5 rounded-full"></span>
                        <h3 class="text-base font-bold text-white">{{ $task->title }}</h3>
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
                </div>

                <p style="color: #cbd5e1;" class="text-sm leading-relaxed">
                    {{ $task->description ?: '-' }}
                </p>

                <div style="border-top: 1px solid #1f2937; color: #cbd5e1;"
                     class="text-xs sm:text-sm flex flex-wrap gap-6 pt-4">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        <strong style="color: #94a3b8;">{{ __('Project') }}:</strong>
                        <span class="font-semibold text-white">{{ $task->project?->title ?? '-' }}</span>
                    </span>

                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <strong style="color: #94a3b8;">{{ __('Assigned To') }}:</strong>
                        <span class="font-semibold text-white">{{ $task->assignee?->name ?? __('Unassigned') }}</span>
                    </span>

                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <strong style="color: #94a3b8;">{{ __('Created By') }}:</strong>
                        <span class="font-semibold text-white">{{ $task->creator?->name ?? '-' }}</span>
                    </span>

                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <strong style="color: #94a3b8;">{{ __('Due Date') }}:</strong>
                        <span class="font-semibold text-white">{{ $task->due_date?->format('Y-m-d') ?? '-' }}</span>
                    </span>
                </div>

                <!-- Status Update Form -->
                <form action="{{ route('tasks.status', $task) }}" method="POST"
                      style="border-top: 1px solid #1f2937;"
                      class="flex flex-wrap items-center gap-3 pt-4">
                    @csrf
                    @method('PATCH')
                    <label style="color: #cbd5e1;" class="text-sm font-semibold">{{ __('Status') }}:</label>
                    <select name="status"
                            style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                            class="rounded-xl shadow-xs text-sm px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="pending" @selected($task->status === 'pending')>{{ __('Pending') }}</option>
                        <option value="in_progress" @selected($task->status === 'in_progress')>{{ __('In Progress') }}</option>
                        <option value="completed" @selected($task->status === 'completed')>{{ __('Completed') }}</option>
                    </select>
                    <button type="submit"
                            style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                            class="inline-flex items-center gap-1.5 px-4 py-2 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>{{ __('Update Status') }}</span>
                    </button>
                </form>
            </div>

            <!-- Attachments Card -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl p-6 sm:p-7 shadow-2xl space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                        </svg>
                        <h3 class="text-base font-bold text-white">{{ __('Attachments') }}</h3>
                    </div>
                    <span style="color: #a5b4fc; background-color: rgba(99, 102, 241, 0.16); border: 1px solid rgba(129, 140, 248, 0.28);"
                          class="px-3 py-0.5 rounded-full text-xs font-bold">
                        {{ $task->attachments->count() }}
                    </span>
                </div>

                @if ($errors->has('attachment'))
                    <div style="background-color: rgba(225, 29, 72, 0.16); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.35);"
                         class="p-3.5 rounded-2xl text-sm font-medium">
                        {{ $errors->first('attachment') }}
                    </div>
                @endif

                @can('upload task attachments')
                    <form action="{{ route('tasks.attachments.store', $task) }}" method="POST"
                          enctype="multipart/form-data"
                          style="border-bottom: 1px solid #1f2937;"
                          class="flex flex-wrap items-center justify-between gap-3 pb-5"
                          x-data="{ fileName: '', emptyLabel: @js(__('No file chosen')) }">
                        @csrf
                        <div class="flex flex-wrap items-center gap-3">
                            <input type="file"
                                   id="attachment-input"
                                   name="attachment"
                                   required
                                   style="display: none;"
                                   @change="fileName = $event.target.files.length ? $event.target.files[0].name : ''">

                            <label for="attachment-input"
                                   style="background: linear-gradient(135deg, #2563eb, #4f46e5); color: #ffffff; border: 1px solid rgba(147, 197, 253, 0.35);"
                                   class="inline-flex items-center gap-2 py-2 px-4 rounded-xl text-xs font-bold shadow hover:opacity-95 cursor-pointer transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                </svg>
                                <span>{{ __('Choose File') }}</span>
                            </label>

                            <span style="color: #cbd5e1;"
                                  class="text-xs font-medium"
                                  x-text="fileName || emptyLabel"></span>

                            <span style="color: #94a3b8;" class="text-xs font-medium">
                                ({{ __('Max size') }}: 20MB)
                            </span>
                        </div>

                        <button type="submit"
                                style="background: linear-gradient(135deg, #059669, #0d9488);"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>{{ __('Upload') }}</span>
                        </button>
                    </form>
                @endcan

                @if ($task->attachments->isEmpty())
                    <p style="color: #9ca3af;" class="text-sm py-4 text-center">{{ __('No attachments uploaded yet.') }}</p>
                @else
                    <ul style="border-color: #1f2937;" class="divide-y">
                        @foreach ($task->attachments as $attachment)
                            <li style="border-color: #1f2937;" class="py-3.5 flex flex-wrap items-center justify-between gap-3 text-sm">
                                <div class="flex items-center gap-2.5">
                                    <div style="background-color: rgba(99, 102, 241, 0.16); color: #a5b4fc;"
                                         class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-bold text-white">{{ $attachment->original_name }}</span>
                                        <span style="color: #94a3b8;" class="text-xs ms-2">({{ $attachment->uploader?->name ?? '-' }})</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2.5">
                                    <a href="{{ route('attachments.download', $attachment) }}"
                                       style="background-color: rgba(59, 130, 246, 0.16); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35);"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold rounded-xl hover:bg-blue-500/25 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        <span>{{ __('Download') }}</span>
                                    </a>

                                    @if (auth()->user()->hasRole('admin') || $attachment->uploaded_by === auth()->id())
                                        <form action="{{ route('attachments.destroy', $attachment) }}" method="POST"
                                              onsubmit="return confirm('{{ __('Are you sure you want to delete this attachment?') }}');">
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
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Activity & Comments Card -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl p-6 sm:p-7 shadow-2xl space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                        <h3 class="text-base font-bold text-white">{{ __('Activity & Comments') }}</h3>
                    </div>
                    <span style="color: #a5b4fc; background-color: rgba(99, 102, 241, 0.16); border: 1px solid rgba(129, 140, 248, 0.28);"
                          class="px-3 py-0.5 rounded-full text-xs font-bold">
                        {{ $task->comments->count() }}
                    </span>
                </div>

                @if ($errors->has('body'))
                    <div style="background-color: rgba(225, 29, 72, 0.16); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.35);"
                         class="p-3.5 rounded-2xl text-sm font-medium">
                        {{ $errors->first('body') }}
                    </div>
                @endif

                <form action="{{ route('tasks.comments.store', $task) }}" method="POST"
                      style="border-bottom: 1px solid #1f2937;"
                      class="space-y-3 pb-5">
                    @csrf
                    <textarea name="body"
                              rows="3"
                              required
                              placeholder="{{ __('Add a progress update or comment...') }}"
                              style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                              class="w-full rounded-2xl text-sm p-3.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('body') }}</textarea>

                    <div class="flex justify-end">
                        <button type="submit"
                                style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            <span>{{ __('Post Comment') }}</span>
                        </button>
                    </div>
                </form>

                @if ($task->comments->isEmpty())
                    <p style="color: #9ca3af;" class="text-sm py-4 text-center">{{ __('No comments yet.') }}</p>
                @else
                    <div style="border-color: #1f2937;" class="divide-y">
                        @foreach ($task->comments as $comment)
                            @php
                                $canManageComment = auth()->user()->hasRole('admin') || $comment->user_id === auth()->id();
                            @endphp
                            <div x-data="{ editing: false }"
                                 style="border-color: #1f2937;"
                                 class="py-4 space-y-2">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-white">{{ $comment->user?->name ?? '-' }}</span>
                                        <span style="color: #94a3b8;">{{ $comment->created_at?->diffForHumans() }}</span>
                                    </div>

                                    @if ($canManageComment)
                                        <div class="flex items-center gap-2">
                                            <button type="button"
                                                    @click="editing = ! editing"
                                                    style="background-color: rgba(59, 130, 246, 0.16); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35);"
                                                    class="px-2.5 py-1 text-xs font-bold rounded-lg hover:bg-blue-500/25 transition">
                                                {{ __('Edit') }}
                                            </button>

                                            <form action="{{ route('comments.destroy', $comment) }}" method="POST"
                                                  onsubmit="return confirm('{{ __('Are you sure you want to delete this comment?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        style="background-color: rgba(225, 29, 72, 0.18); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.35);"
                                                        class="px-2.5 py-1 text-xs font-bold rounded-lg hover:bg-rose-600/30 transition">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>

                                <p x-show="! editing"
                                   style="color: #e2e8f0;"
                                   class="text-sm leading-relaxed whitespace-pre-line">{{ $comment->body }}</p>

                                @if ($canManageComment)
                                    <form x-show="editing"
                                          action="{{ route('comments.update', $comment) }}"
                                          method="POST"
                                          class="space-y-2 pt-1">
                                        @csrf
                                        @method('PATCH')
                                        <textarea name="body"
                                                  rows="2"
                                                  required
                                                  style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                                  class="w-full rounded-xl text-sm p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ $comment->body }}</textarea>

                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button"
                                                    @click="editing = false"
                                                    style="background-color: rgba(255, 255, 255, 0.06); color: #cbd5e1; border: 1px solid #374151;"
                                                    class="px-3 py-1.5 text-xs font-bold rounded-xl hover:bg-white/10 transition">
                                                {{ __('Cancel') }}
                                            </button>
                                            <button type="submit"
                                                    style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                                                    class="px-3.5 py-1.5 text-xs font-bold text-white rounded-xl shadow hover:opacity-95 transition">
                                                {{ __('Save') }}
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>