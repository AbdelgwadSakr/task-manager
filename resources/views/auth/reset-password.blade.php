<x-guest-layout>
    <!-- Header Badge -->
    <div class="mb-5 text-center space-y-2">
        <div style="background: linear-gradient(135deg, #4338ca, #2563eb);"
             class="w-12 h-12 mx-auto rounded-2xl text-white flex items-center justify-center shadow-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4" />
            </svg>
        </div>
        <h1 class="text-lg font-extrabold text-white">{{ __('Reset Password') }}</h1>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" style="color: #cbd5e1;" class="block text-xs font-semibold mb-1.5">
                {{ __('Email') }}
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email', $request->email) }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="name@example.com"
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151; caret-color: #818cf8;"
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
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151; caret-color: #818cf8;"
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
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151; caret-color: #818cf8;"
                   class="block w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-rose-400" />
        </div>

        <div style="border-top: 1px solid #1f2937;" class="flex items-center justify-end pt-4 mt-4">
            <button type="submit"
                    style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                    class="inline-flex items-center gap-1.5 px-5 py-2.5 text-white text-xs sm:text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ __('Reset Password') }}</span>
            </button>
        </div>
    </form>
</x-guest-layout>