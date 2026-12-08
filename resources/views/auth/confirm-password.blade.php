<x-guest-layout>
    <!-- Header Badge -->
    <div class="mb-5 text-center space-y-2">
        <div style="background: linear-gradient(135deg, #4338ca, #2563eb);"
             class="w-12 h-12 mx-auto rounded-2xl text-white flex items-center justify-center shadow-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
        <h1 class="text-lg font-extrabold text-white">{{ __('Confirm Password') }}</h1>
    </div>

    <div style="color: #94a3b8;" class="mb-4 text-xs leading-relaxed">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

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
                   style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151; caret-color: #818cf8;"
                   class="block w-full rounded-xl shadow-xs text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-rose-400" />
        </div>

        <div style="border-top: 1px solid #1f2937;" class="flex items-center justify-end pt-4 mt-4">
            <button type="submit"
                    style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                    class="inline-flex items-center gap-1.5 px-5 py-2.5 text-white text-xs sm:text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ __('Confirm') }}</span>
            </button>
        </div>
    </form>
</x-guest-layout>