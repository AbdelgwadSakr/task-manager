<nav x-data="{ open: false }"
     style="background-color: #0f172a; border-bottom: 1px solid rgba(165, 180, 252, 0.16); color: #f8fafc;">
    @php
        $user = Auth::user();
        $unreadNotifications = $user ? $user->unreadNotifications : collect();
        $unreadCount = $unreadNotifications->count();
        $currentLocale = app()->getLocale();
        $currentLanguageLabel = $currentLocale === 'ar' ? 'العربية' : 'English';
    @endphp

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-9 w-auto fill-current text-indigo-400" />
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center">
                    <a href="{{ route('dashboard') }}"
                       style="{{ request()->routeIs('dashboard') ? 'color: #ffffff; border-bottom: 2px solid #818cf8;' : 'color: #cbd5e1;' }}"
                       class="inline-flex items-center px-1 pt-1 h-full text-sm font-semibold hover:text-white transition">
                        {{ __('Dashboard') }}
                    </a>

                    @role('admin')
                        <a href="{{ route('projects.index') }}"
                           style="{{ request()->routeIs('projects.*') ? 'color: #ffffff; border-bottom: 2px solid #818cf8;' : 'color: #cbd5e1;' }}"
                           class="inline-flex items-center px-1 pt-1 h-full text-sm font-semibold hover:text-white transition">
                            {{ __('Projects') }}
                        </a>
                    @endrole

                    <a href="{{ route('tasks.index') }}"
                       style="{{ request()->routeIs('tasks.*') ? 'color: #ffffff; border-bottom: 2px solid #818cf8;' : 'color: #cbd5e1;' }}"
                       class="inline-flex items-center px-1 pt-1 h-full text-sm font-semibold hover:text-white transition">
                        {{ __('Tasks') }}
                    </a>

                    @role('admin')
                        <a href="{{ route('admin.users.index') }}"
                           style="{{ request()->routeIs('admin.users.*') ? 'color: #ffffff; border-bottom: 2px solid #818cf8;' : 'color: #cbd5e1;' }}"
                           class="inline-flex items-center px-1 pt-1 h-full text-sm font-semibold hover:text-white transition">
                            {{ __('Manage User Roles') }}
                        </a>
                    @endrole
                </div>
            </div>

            <!-- Right Side (Language Dropdown + Notifications + Settings Dropdown) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-2.5">
                <!-- Language Switcher Dropdown (Desktop) -->
                <x-dropdown align="right" width="44">
                    <x-slot name="trigger">
                        <button type="button"
                                style="background-color: rgba(255, 255, 255, 0.06); color: #f8fafc; border: 1px solid rgba(165, 180, 252, 0.2);"
                                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold rounded-xl hover:bg-white/10 focus:outline-none transition ease-in-out duration-150">
                            <svg class="w-4 h-4 text-indigo-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                            </svg>
                            <span>{{ $currentLanguageLabel }}</span>
                            <svg class="fill-current h-3.5 w-3.5 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="divide-y divide-slate-800">
                            <a href="{{ route('locale.switch', 'ar') }}"
                               style="{{ $currentLocale === 'ar' ? 'background-color: rgba(99, 102, 241, 0.22); color: #ffffff;' : 'color: #e2e8f0;' }}"
                               class="flex items-center justify-between px-4 py-2.5 text-xs font-semibold hover:bg-white/5 transition">
                                <span>العربية</span>
                                @if ($currentLocale === 'ar')
                                    <span class="text-indigo-300">✓</span>
                                @endif
                            </a>
                            <a href="{{ route('locale.switch', 'en') }}"
                               style="{{ $currentLocale === 'en' ? 'background-color: rgba(99, 102, 241, 0.22); color: #ffffff;' : 'color: #e2e8f0;' }}"
                               class="flex items-center justify-between px-4 py-2.5 text-xs font-semibold hover:bg-white/5 transition">
                                <span>English</span>
                                @if ($currentLocale === 'en')
                                    <span class="text-indigo-300">✓</span>
                                @endif
                            </a>
                        </div>
                    </x-slot>
                </x-dropdown>

                <!-- Notifications Dropdown -->
                <x-dropdown align="right" width="80">
                    <x-slot name="trigger">
                        <button type="button"
                                style="background-color: rgba(255, 255, 255, 0.06); color: #e2e8f0; border: 1px solid rgba(165, 180, 252, 0.2);"
                                class="relative inline-flex items-center gap-1.5 px-3 py-2 text-sm leading-4 font-medium rounded-xl hover:bg-white/10 focus:outline-none transition ease-in-out duration-150">
                            <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span>{{ __('Notifications') }}</span>
                            @if ($unreadCount > 0)
                                <span style="background-color: #e11d48; color: #ffffff;"
                                      class="ms-1 px-2 py-0.5 text-xs font-bold rounded-full">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div style="border-color: rgba(148, 163, 184, 0.16);" class="px-4 py-2.5 border-b flex items-center justify-between text-xs">
                            <div class="flex items-center gap-1.5">
                                <span class="font-bold text-slate-100">{{ __('Notifications') }}</span>
                                @if ($unreadCount > 0)
                                    <span style="background-color: rgba(225, 29, 72, 0.22); color: #fda4af;"
                                          class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </div>
                            @if ($unreadCount > 0)
                                <form method="POST" action="{{ route('notifications.readAll') }}">
                                    @csrf
                                    <button type="submit" class="text-indigo-300 hover:text-white hover:underline font-semibold transition">
                                        {{ __('Mark all as read') }}
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-800">
                            @forelse ($unreadNotifications->take(10) as $notification)
                                @php
                                    $data = $notification->data;
                                    $message = match ($data['type'] ?? '') {
                                        'assigned' => ($data['actor_name'] ?? '') . ' ' . __('assigned you task') . ': ' . ($data['task_title'] ?? ''),
                                        'status_updated' => ($data['actor_name'] ?? '') . ' ' . __('updated task status to') . ' ' . __($data['extra'] ?? '') . ' (' . ($data['task_title'] ?? '') . ')',
                                        'attachment_uploaded' => ($data['actor_name'] ?? '') . ' ' . __('uploaded attachment') . ': ' . ($data['task_title'] ?? ''),
                                        'comment_added' => ($data['actor_name'] ?? '') . ' ' . __('commented on task') . ': ' . ($data['task_title'] ?? ''),
                                        'comment_updated' => ($data['actor_name'] ?? '') . ' ' . __('updated a comment on task') . ': ' . ($data['task_title'] ?? ''),
                                        'comment_deleted' => ($data['actor_name'] ?? '') . ' ' . __('deleted a comment on task') . ': ' . ($data['task_title'] ?? ''),
                                        default => $data['task_title'] ?? __('Notifications'),
                                    };
                                @endphp
                                <a href="{{ route('notifications.read', $notification->id) }}"
                                   style="background-color: rgba(99, 102, 241, 0.07);"
                                   class="block px-4 py-3 text-xs text-slate-100 hover:bg-white/10 transition space-y-1">
                                    <div class="flex items-start gap-2">
                                        <span style="background-color: #818cf8;" class="w-2 h-2 rounded-full mt-1 shrink-0"></span>
                                        <span class="font-medium leading-relaxed">{{ $message }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-400 ps-4">
                                        {{ $notification->created_at?->diffForHumans() }}
                                    </div>
                                </a>
                            @empty
                                <div class="px-4 py-6 text-center space-y-1.5">
                                    <div style="background-color: rgba(99, 102, 241, 0.12); color: #a5b4fc;"
                                         class="w-8 h-8 mx-auto rounded-xl flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                    </div>
                                    <p class="text-xs font-semibold text-slate-300">{{ __('No new notifications.') }}</p>
                                    <p class="text-[11px] text-slate-400">{{ __("You're all caught up!") }}</p>
                                </div>
                            @endforelse
                        </div>
                    </x-slot>
                </x-dropdown>

                <!-- Settings Dropdown -->
                <div class="ms-1">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button"
                                    style="background-color: rgba(255, 255, 255, 0.06); color: #f8fafc; border: 1px solid rgba(165, 180, 252, 0.2);"
                                    class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-xl hover:bg-white/10 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ $user?->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button type="button" @click="open = ! open"
                        style="color: #e2e8f0;"
                        class="inline-flex items-center justify-center p-2 rounded-md hover:bg-white/10 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}"
         style="background-color: #111827; border-top: 1px solid rgba(165, 180, 252, 0.16);"
         class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <a href="{{ route('dashboard') }}"
               style="{{ request()->routeIs('dashboard') ? 'background-color: rgba(99, 102, 241, 0.22); color: #ffffff;' : 'color: #cbd5e1;' }}"
               class="block px-3 py-2 rounded-lg text-sm font-semibold">
                {{ __('Dashboard') }}
            </a>

            @role('admin')
                <a href="{{ route('projects.index') }}"
                   style="{{ request()->routeIs('projects.*') ? 'background-color: rgba(99, 102, 241, 0.22); color: #ffffff;' : 'color: #cbd5e1;' }}"
                   class="block px-3 py-2 rounded-lg text-sm font-semibold">
                    {{ __('Projects') }}
                </a>
            @endrole

            <a href="{{ route('tasks.index') }}"
               style="{{ request()->routeIs('tasks.*') ? 'background-color: rgba(99, 102, 241, 0.22); color: #ffffff;' : 'color: #cbd5e1;' }}"
               class="block px-3 py-2 rounded-lg text-sm font-semibold">
                {{ __('Tasks') }}
            </a>

            @role('admin')
                <a href="{{ route('admin.users.index') }}"
                   style="{{ request()->routeIs('admin.users.*') ? 'background-color: rgba(99, 102, 241, 0.22); color: #ffffff;' : 'color: #cbd5e1;' }}"
                   class="block px-3 py-2 rounded-lg text-sm font-semibold">
                    {{ __('Manage User Roles') }}
                </a>
            @endrole

            <!-- Language Switcher (Mobile) -->
            <div x-data="{ langOpen: false }" class="px-2 pt-1">
                <button type="button"
                        @click="langOpen = ! langOpen"
                        style="background-color: rgba(255, 255, 255, 0.06); color: #f8fafc; border: 1px solid rgba(165, 180, 252, 0.2);"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold">
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                        </svg>
                        <span>{{ $currentLanguageLabel }}</span>
                    </span>
                    <svg class="w-4 h-4 text-slate-300 transition-transform" :class="{ 'rotate-180': langOpen }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="langOpen"
                     style="background-color: #1f2937; border: 1px solid #374151;"
                     class="mt-1.5 rounded-xl overflow-hidden divide-y divide-gray-700">
                    <a href="{{ route('locale.switch', 'ar') }}"
                       class="flex items-center justify-between px-4 py-2.5 text-xs font-semibold {{ $currentLocale === 'ar' ? 'bg-indigo-600/30 text-white font-bold' : 'text-slate-200' }}">
                        <span>العربية</span>
                        @if ($currentLocale === 'ar')
                            <span class="text-indigo-300">✓</span>
                        @endif
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="flex items-center justify-between px-4 py-2.5 text-xs font-semibold {{ $currentLocale === 'en' ? 'bg-indigo-600/30 text-white font-bold' : 'text-slate-200' }}">
                        <span>English</span>
                        @if ($currentLocale === 'en')
                            <span class="text-indigo-300">✓</span>
                        @endif
                    </a>
                </div>
            </div>

            @if ($unreadCount > 0)
                <div class="px-3 py-2 flex items-center justify-between text-xs font-bold">
                    <span style="color: #fda4af;">{{ __('Notifications') }} ({{ $unreadCount }})</span>
                    <form method="POST" action="{{ route('notifications.readAll') }}">
                        @csrf
                        <button type="submit" class="text-indigo-300 hover:underline">
                            {{ __('Mark all as read') }}
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div style="border-top: 1px solid rgba(165, 180, 252, 0.16);" class="pt-4 pb-3 px-4">
            <div class="font-semibold text-base text-white">{{ $user?->name }}</div>
            <div style="color: #94a3b8;" class="font-medium text-xs mt-0.5">{{ $user?->email }}</div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}"
                   style="color: #cbd5e1;"
                   class="block py-1.5 text-sm hover:text-white">
                    {{ __('Profile') }}
                </a>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a href="{{ route('logout') }}"
                       style="color: #fda4af;"
                       class="block py-1.5 text-sm hover:opacity-90"
                       onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>