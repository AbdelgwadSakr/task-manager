<x-app-layout>
    <style>
        /* توحيد خلفية جزء الهيدر مع بقية الصفحات الداكنة */
        header.bg-white.shadow {
            background: linear-gradient(90deg, #0f172a 0%, #1e1b4b 55%, #0f172a 100%) !important;
            border-bottom: 1px solid rgba(165, 180, 252, 0.16) !important;
            box-shadow: none !important;
        }

        /* تنسيق النماذج الداخلية في صفحة الملف الشخصي لتتناسب مع الخلفية الداكنة */
        .profile-dark-card h2 {
            color: #f8fafc !important;
        }
        .profile-dark-card p {
            color: #94a3b8 !important;
        }
        .profile-dark-card label {
            color: #cbd5e1 !important;
        }
        .profile-dark-card input[type="text"],
        .profile-dark-card input[type="email"],
        .profile-dark-card input[type="password"] {
            background-color: #1f2937 !important;
            color: #f8fafc !important;
            border: 1px solid #374151 !important;
            border-radius: 0.75rem !important;
        }
        .profile-dark-card input:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.35) !important;
            outline: none !important;
        }
        .profile-dark-card button[type="submit"]:not(.bg-red-600) {
            background: linear-gradient(135deg, #4338ca, #4f46e5) !important;
            color: #ffffff !important;
            border-radius: 0.75rem !important;
        }
    </style>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div style="background: linear-gradient(135deg, #4338ca, #2563eb);"
                     class="w-10 h-10 rounded-xl text-white flex items-center justify-center shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <h2 style="color: #f8fafc;" class="font-bold text-xl leading-tight">
                        {{ __('Profile') }}
                    </h2>
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
               style="background-color: rgba(255, 255, 255, 0.08); color: #e2e8f0; border: 1px solid rgba(165, 180, 252, 0.25);"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-white/15 transition">
                <svg class="w-4 h-4 text-indigo-300 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>{{ __('Dashboard') }}</span>
            </a>
        </div>
    </x-slot>

    <div style="background: linear-gradient(180deg, #0f172a 0%, #111827 60%, #0f172a 100%); color: #f8fafc; min-height: 100vh;" class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Update Profile Information -->
            <div style="background-color: #111827; border: 1px solid #1f2937;"
                 class="profile-dark-card p-6 sm:p-8 shadow-2xl rounded-3xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div style="background-color: #111827; border: 1px solid #1f2937;"
                 class="profile-dark-card p-6 sm:p-8 shadow-2xl rounded-3xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div style="background-color: #111827; border: 1px solid rgba(244, 63, 94, 0.28);"
                 class="profile-dark-card p-6 sm:p-8 shadow-2xl rounded-3xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>