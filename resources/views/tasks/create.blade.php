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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div>
                    <h2 style="color: #f8fafc;" class="font-bold text-xl leading-tight">
                        {{ __('Create Task') }}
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
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl p-6 sm:p-8 shadow-2xl">
                <div class="flex items-center gap-2.5 pb-5 mb-6" style="border-bottom: 1px solid #1f2937;">
                    <span style="background-color: #818cf8;" class="w-2.5 h-2.5 rounded-full"></span>
                    <h3 class="text-base font-bold text-white">{{ __('Task Information') }}</h3>
                </div>

                <form action="{{ route('tasks.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Project -->
                    <div>
                        <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                            {{ __('Project') }} <span style="color: #fda4af;">*</span>
                        </label>
                        <select name="project_id" required
                                style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">{{ __('Select Project') }}</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>
                                    {{ $project->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <p style="color: #fda4af;" class="text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Assigned To -->
                    <div>
                        <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                            {{ __('Assigned To') }}
                        </label>
                        <select name="assigned_to"
                                style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">{{ __('Unassigned') }}</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('assigned_to') == $employee->id)>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <p style="color: #fda4af;" class="text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Title -->
                    <div>
                        <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                            {{ __('Title') }} <span style="color: #fda4af;">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                               placeholder="{{ __('Enter task title...') }}"
                               style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                               class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('title')
                            <p style="color: #fda4af;" class="text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description (Optional) -->
                    <div>
                        <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                            {{ __('Description') }}
                        </label>
                        <textarea name="description" rows="4"
                                  placeholder="{{ __('Write task details or notes...') }}"
                                  style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                  class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
                        @error('description')
                            <p style="color: #fda4af;" class="text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Priority & Due Date -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                                {{ __('Priority') }} <span style="color: #fda4af;">*</span>
                            </label>
                            <select name="priority" required
                                    style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                    class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">{{ __('Select Priority') }}</option>
                                <option value="low" @selected(old('priority') === 'low')>{{ __('Low') }}</option>
                                <option value="medium" @selected(old('priority') === 'medium')>{{ __('Medium') }}</option>
                                <option value="high" @selected(old('priority') === 'high')>{{ __('High') }}</option>
                            </select>
                            @error('priority')
                                <p style="color: #fda4af;" class="text-xs mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                                {{ __('Due Date') }} <span style="color: #fda4af;">*</span>
                            </label>
                            <input type="date" name="due_date" value="{{ old('due_date') }}" required
                                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151; color-scheme: dark;"
                                   class="w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('due_date')
                                <p style="color: #fda4af;" class="text-xs mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div style="border-top: 1px solid #1f2937;" class="pt-5 flex items-center justify-end gap-3">
                        <a href="{{ route('tasks.index') }}"
                           style="background-color: rgba(255, 255, 255, 0.06); color: #e2e8f0; border: 1px solid #374151;"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10 transition">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>{{ __('Cancel') }}</span>
                        </a>

                        <button type="submit"
                                style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                                class="inline-flex items-center gap-1.5 px-5 py-2.5 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ __('Save Task') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>