<x-guest-layout>
    <!-- Header Badge -->
    <div class="mb-6 text-center space-y-1.5">
        <h1 class="text-xl font-extrabold text-white">{{ __('Log in') }}</h1>
        <p style="color: #94a3b8;" class="text-xs">{{ __('Sign in to access your workspace') }}</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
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
                   autocomplete="username"
                   placeholder="name@example.com"
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                   class="block w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-rose-400" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                {{ __('Password') }}
            </label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                   class="block w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-rose-400" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       style="background-color: #1f2937; border-color: #4b5563;"
                       class="rounded text-indigo-500 focus:ring-indigo-500" />
                <span style="color: #cbd5e1;" class="ms-2 text-xs font-medium">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div style="border-top: 1px solid #1f2937;" class="flex flex-wrap items-center justify-between gap-3 pt-4 mt-4">
            @if (Route::has('password.request'))
                <a style="color: #a5b4fc;"
                   class="underline text-xs font-medium hover:text-white rounded-md focus:outline-none transition"
                   href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button type="submit"
                    style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                    class="inline-flex items-center gap-1.5 px-5 py-2.5 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14" />
                </svg>
                <span>{{ __('Log in') }}</span>
            </button>
        </div>
    </form>
    @if (Route::has('register'))
    <div style="border-top: 1px solid rgba(165, 180, 252, 0.16); color: #cbd5e1;"
         class="mt-6 pt-4 text-center text-xs">
        <span>{{ __("Don't have an account?") }}</span>
        <a href="{{ route('register') }}"
           style="color: #a5b4fc;"
           class="font-bold hover:text-white underline ms-1 transition">
            {{ __('Register') }}
        </a>
    </div>
@endif
</x-guest-layout>