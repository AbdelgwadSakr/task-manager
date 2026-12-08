@if (session('success') || session('status') || session('error') || $errors->any())
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-3">
        @if (session('success'))
            <div style="background-color: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.35); color: #a7f3d0;"
                 class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold shadow-lg">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ __(session('success')) }}</span>
                </div>
            </div>
        @endif

        @if (session('status'))
            <div style="background-color: rgba(59, 130, 246, 0.14); border: 1px solid rgba(59, 130, 246, 0.35); color: #bfdbfe;"
                 class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold shadow-lg">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0 text-blue-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ __(session('status')) }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div style="background-color: rgba(244, 63, 94, 0.14); border: 1px solid rgba(244, 63, 94, 0.35); color: #fecdd3;"
                 class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold shadow-lg">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0 text-rose-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ __(session('error')) }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div style="background-color: rgba(244, 63, 94, 0.14); border: 1px solid rgba(244, 63, 94, 0.35); color: #fecdd3;"
                 class="px-4 py-3.5 rounded-2xl text-sm shadow-lg space-y-1.5">
                <div class="flex items-center gap-2 font-bold">
                    <svg class="w-5 h-5 shrink-0 text-rose-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>{{ __('Please fix the following errors:') }}</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 opacity-90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif