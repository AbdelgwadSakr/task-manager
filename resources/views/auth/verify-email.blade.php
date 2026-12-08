<x-guest-layout>
    <!-- Header Badge -->
    <div class="mb-5 text-center space-y-2">
        <div style="background: linear-gradient(135deg, #4338ca, #2563eb);"
             class="w-12 h-12 mx-auto rounded-2xl text-white flex items-center justify-center shadow-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>
        <h1 class="text-lg font-extrabold text-white">{{ __('Verify Email Address') }}</h1>
    </div>

    <div style="color: #94a3b8;" class="mb-4 text-xs leading-relaxed">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div style="background-color: rgba(16, 185, 129, 0.14); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.3);"
             class="mb-4 p-3.5 rounded-xl font-medium text-xs leading-relaxed">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div style="border-top: 1px solid #1f2937;" class="mt-5 pt-4 flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit"
                    style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 text-white text-xs sm:text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span>{{ __('Resend Verification Email') }}</span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    style="color: #cbd5e1;"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold hover:text-white underline rounded-md focus:outline-none transition">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>{{ __('Log Out') }}</span>
            </button>
        </form>
    </div>
</x-guest-layout>