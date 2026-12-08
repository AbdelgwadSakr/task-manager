<x-guest-layout>
    <!-- Header Badge -->
    <div class="mb-6 text-center space-y-2">
        <div style="background: linear-gradient(135deg, #4338ca, #2563eb);"
             class="w-12 h-12 mx-auto rounded-2xl text-white flex items-center justify-center shadow-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
        </div>
        <h1 class="text-xl font-extrabold text-white">{{ __('Register') }}</h1>
        <p style="color: #94a3b8;" class="text-xs">{{ __('Create a new account to join the workspace') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                {{ __('Name') }}
            </label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="{{ __('Enter your full name') }}"
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                   class="block w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-rose-400" />
        </div>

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
                   autocomplete="new-password"
                   placeholder="••••••••"
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                   class="block w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-rose-400" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                {{ __('Confirm Password') }}
            </label>
            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="••••••••"
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                   class="block w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-rose-400" />
        </div>

        <div style="border-top: 1px solid #1f2937;" class="flex flex-wrap items-center justify-between gap-3 pt-4 mt-4">
            <a style="color: #a5b4fc;"
               class="underline text-xs font-medium hover:text-white rounded-md focus:outline-none transition"
               href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <button type="submit"
                    style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                    class="inline-flex items-center gap-1.5 px-5 py-2.5 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ __('Register') }}</span>
            </button>
        </div>
    </form>
</x-guest-layout>