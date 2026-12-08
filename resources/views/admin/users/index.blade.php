<x-app-layout>
    <style>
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h2 style="color: #f8fafc;" class="font-bold text-xl leading-tight">
                        {{ __('Manage User Roles') }}
                    </h2>
                </div>
            </div>
        </div>
    </x-slot>

    <div style="background: linear-gradient(180deg, #0f172a 0%, #111827 60%, #0f172a 100%); color: #f8fafc; min-height: 100vh;" class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Search Card -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl p-6 shadow-2xl">
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="{{ __('Search by name or email...') }}"
                           style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                           class="flex-1 rounded-xl text-sm px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                    <div class="flex items-center gap-2">
                        @if ($search !== '')
                            <a href="{{ route('admin.users.index') }}"
                               style="background-color: rgba(255, 255, 255, 0.06); color: #e2e8f0; border: 1px solid #374151;"
                               class="px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10 transition">
                                {{ __('Reset') }}
                            </a>
                        @endif

                        <button type="submit"
                                style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                                class="px-5 py-2.5 text-white text-sm font-semibold rounded-xl shadow hover:opacity-95 transition">
                            {{ __('Search') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Users Table Card -->
            <div style="background-color: #111827; border: 1px solid #1f2937;" class="rounded-3xl shadow-2xl overflow-hidden">
                <div style="background-color: #1f2937; border-bottom: 1px solid #374151;" class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span style="background-color: #818cf8;" class="w-2.5 h-2.5 rounded-full"></span>
                        <h3 class="font-bold text-white text-sm">{{ __('Users & Roles') }}</h3>
                    </div>
                    <span style="color: #a5b4fc; background-color: rgba(99, 102, 241, 0.16); border: 1px solid rgba(129, 140, 248, 0.28);"
                          class="px-3 py-0.5 rounded-full text-xs font-bold">
                        {{ $users->total() }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead style="background-color: rgba(31, 41, 55, 0.65); color: #cbd5e1; border-bottom: 1px solid #1f2937;">
                            <tr>
                                <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Name') }}</th>
                                <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Email') }}</th>
                                <th class="px-5 py-3.5 text-start font-bold text-xs uppercase tracking-wider">{{ __('Current Role') }}</th>
                                <th class="px-5 py-3.5 text-end font-bold text-xs uppercase tracking-wider">{{ __('Change Role') }}</th>
                            </tr>
                        </thead>

                        <tbody style="border-color: #1f2937;" class="divide-y">
                            @forelse ($users as $userItem)
                                @php
                                    $currentRole = $userItem->getRoleNames()->first() ?? 'employee';
                                @endphp
                                <tr style="border-color: #1f2937;" class="hover:bg-white/5 transition">
                                    <td class="px-5 py-4 font-bold text-white">{{ $userItem->name }}</td>
                                    <td style="color: #cbd5e1;" class="px-5 py-4 text-xs">{{ $userItem->email }}</td>
                                    <td class="px-5 py-4">
                                        @if ($currentRole === 'admin')
                                            <span style="background-color: rgba(99, 102, 241, 0.22); color: #c7d2fe; border: 1px solid rgba(129, 140, 248, 0.4);"
                                                  class="px-3 py-1 text-xs font-bold rounded-full">
                                                {{ __(ucfirst($currentRole)) }}
                                            </span>
                                        @else
                                            <span style="background-color: #374151; color: #e5e7eb; border: 1px solid #4b5563;"
                                                  class="px-3 py-1 text-xs font-bold rounded-full">
                                                {{ __(ucfirst($currentRole)) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-end">
                                        <form method="POST" action="{{ route('admin.users.role.update', $userItem) }}" class="inline-flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <select name="role"
                                                    style="background-color: #1f2937; color: #f8fafc; border: 1px solid #374151;"
                                                    class="rounded-xl text-xs font-semibold px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                                @foreach ($roles as $roleName)
                                                    <option value="{{ $roleName }}" @selected($currentRole === $roleName)>
                                                        {{ __(ucfirst($roleName)) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button type="submit"
                                                    style="background: linear-gradient(135deg, #4338ca, #4f46e5);"
                                                    class="px-3.5 py-1.5 text-xs font-bold text-white rounded-xl shadow hover:opacity-95 transition">
                                                {{ __('Save') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center">
                                        <p class="text-sm font-bold text-white">{{ __('No users found.') }}</p>
                                        <p style="color: #9ca3af;" class="text-xs mt-1">
                                            {{ __('Try adjusting your search query.') }}
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div style="background-color: #1f2937; border-top: 1px solid #374151;" class="px-6 py-3.5">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>