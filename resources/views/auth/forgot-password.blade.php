<x-guest-layout>
    <!-- Header Badge -->
    <div class="mb-5 text-center space-y-2">
        <div style="background: linear-gradient(135deg, #4338ca, #2563eb);"
             class="w-12 h-12 mx-auto rounded-2xl text-white flex items-center justify-center shadow-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
            </svg>
        </div>
        <h1 class="text-lg font-extrabold text-white">{{ __('Forgot your password?') }}</h1>
    </div>

    <div style="color: #94a3b8;" class="mb-4 text-xs leading-relaxed">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-emerald-400 text-xs font-medium" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                {{ __('Email') }}
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   placeholder="name@example.com"
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151; caret-color: #818cf8;"
                   class="block w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-rose-400" />
        </div>

        <div style="border-top: 1px solid #1f2937;" class="flex items-center justify-between gap-3 pt-4 mt-4">
            <a href="{{ route('login') }}"
               style="color: #a5b4fc;"
               class="text-xs font-medium hover:text-white underline transition">
                {{ __('Back to log in') }}
            </a>

            <button type="submit"
                    style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 text-white text-xs sm:text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span>{{ __('Email Password Reset Link') }}</span>
            </button>
        </div>
    </form>
</x-guest-layout>