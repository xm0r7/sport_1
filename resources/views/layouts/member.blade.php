<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('ui.app_name') }} - {{ __('ui.panel.member') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Cairo', sans-serif; }

            #sidebar nav a svg {
                margin-inline-end: 0.75rem;
                margin-inline-start: 0;
            }

            .sidebar-scroll {
                scrollbar-width: thin;
                scrollbar-color: rgba(6, 182, 212, 0.45) rgba(255, 255, 255, 0.05);
            }

            .sidebar-scroll::-webkit-scrollbar {
                width: 8px;
            }

            .sidebar-scroll::-webkit-scrollbar-track {
                background: rgba(255, 255, 255, 0.04);
                border-radius: 9999px;
            }

            .sidebar-scroll::-webkit-scrollbar-thumb {
                background: linear-gradient(180deg, rgba(6, 182, 212, 0.55), rgba(59, 130, 246, 0.55));
                border-radius: 9999px;
                border: 2px solid rgba(17, 24, 39, 0.45);
            }

            .sidebar-scroll::-webkit-scrollbar-thumb:hover {
                background: linear-gradient(180deg, rgba(6, 182, 212, 0.72), rgba(59, 130, 246, 0.72));
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50">
        @php
            $isRtl = app()->getLocale() === 'ar';
            $sidebarPositionClass = $isRtl
                ? 'right-0 translate-x-full lg:translate-x-0 border-l border-white/10'
                : 'left-0 -translate-x-full lg:translate-x-0 border-r border-white/10';
            $mainOffsetClass = $isRtl ? 'lg:mr-72' : 'lg:ml-72';
            $sidebarToggleClass = $isRtl ? 'translate-x-full' : '-translate-x-full';
            $dropdownAlignClass = $isRtl ? 'right-0' : 'left-0';
        @endphp
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <div class="fixed inset-y-0 z-50 w-72 h-screen bg-gradient-to-b from-gray-900 to-gray-800 transform transition-transform duration-300 ease-in-out shadow-2xl shadow-black/20 {{ $sidebarPositionClass }}" id="sidebar">
                <div class="flex h-screen flex-col overflow-hidden">
                <!-- Logo -->
                <div class="flex items-center justify-center h-16 px-4 bg-gradient-to-r from-cyan-600 to-blue-600 shrink-0">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-cyan-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </div>
                        <span class="text-white font-bold text-lg">{{ __('ui.panel.member') }}</span>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="flex-1 min-h-0 overflow-y-auto sidebar-scroll px-3 pt-4">
                <nav class="px-2 pb-3 space-y-1.5">
                    <!-- Dashboard -->
                    <a href="{{ route('member.dashboard') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.dashboard') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        {{ __('ui.nav.dashboard') }}
                    </a>

                    <!-- Subscriptions -->
                    <a href="{{ route('member.subscriptions.index') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.subscriptions.*') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        {{ __('ui.nav.my_subscriptions') }}
                    </a>

                    <!-- Payments -->
                    <a href="{{ route('member.payments.index') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.payments.*') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        {{ __('ui.nav.my_payments') }}
                    </a>

                    <!-- Attendance -->
                    <a href="{{ route('member.attendance.index') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.attendance.*') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        {{ __('ui.nav.my_attendance') }}
                    </a>

                    <!-- Programs -->
                    <a href="{{ route('member.programs.index') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.programs.*') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        {{ __('ui.nav.my_programs') }}
                    </a>

                    <!-- Sessions -->
                    <a href="{{ route('member.sessions.index') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.sessions.*') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ __('ui.nav.my_sessions') }}
                    </a>

                    <!-- Calendar -->
                    <a href="{{ route('member.calendar.index') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.calendar.*') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ __('ui.nav.my_calendar') }}
                    </a>

                    <!-- Progress -->
                    <a href="{{ route('member.progress.index') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.progress.*') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        {{ __('ui.nav.my_progress') }}
                    </a>

                    <!-- Documents -->
                    <a href="{{ route('member.documents.index') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.documents.*') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        {{ __('ui.nav.my_documents') }}
                    </a>

                    <!-- Notifications -->
                    <a href="{{ route('member.notifications.index') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('member.notifications.*') ? 'bg-cyan-600 text-white' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        {{ __('ui.nav.notifications') }}
                        @php $sidebarUnread = Auth::user()->unreadNotifications()->count(); @endphp
                        @if($sidebarUnread > 0)
                            <span class="ms-auto bg-red-500 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ $sidebarUnread }}</span>
                        @endif
                    </a>
                </nav>
                </div>

                <!-- User Profile Section -->
                <div class="shrink-0 px-4 pb-4 pt-3 border-t border-white/10 mt-2">
                    <div class="flex items-center space-x-3 p-2.5 bg-white/5 backdrop-blur-sm rounded-xl border border-white/10">
                        <div class="w-10 h-10 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">{{ substr(Auth::user()->name, 0, 2) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-300 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="text-gray-300 hover:text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute bottom-full {{ $dropdownAlignClass }} mb-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                                <a href="{{ route('member.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">{{ __('ui.user_menu.profile_settings') }}</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-start px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">{{ __('ui.user_menu.sign_out') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 min-w-0 {{ $mainOffsetClass }}">
                <!-- Top Header -->
                <header class="bg-white shadow-sm border-b border-gray-200">
                    <div class="flex items-center justify-between px-6 py-4">
                        <!-- Mobile menu button -->
                        <button class="lg:hidden text-gray-600 hover:text-gray-900" onclick="document.getElementById('sidebar').classList.toggle('{{ $sidebarToggleClass }}')">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <!-- Page Title -->
                        @isset($header)
                            <div class="flex-1">
                                {{ $header }}
                            </div>
                        @endisset

                        <!-- Header Actions -->
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1 rounded-md border border-gray-200 p-1">
                                <span class="text-xs text-gray-500 px-1">{{ __('ui.locale.label') }}</span>
                                <a href="{{ route('locale.switch', 'ar') }}" class="px-2 py-1 text-xs rounded {{ app()->getLocale() === 'ar' ? 'bg-cyan-100 text-cyan-700' : 'text-gray-600 hover:bg-gray-100' }}">{{ __('ui.locale.switch_to_ar') }}</a>
                                <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-1 text-xs rounded {{ app()->getLocale() === 'en' ? 'bg-cyan-100 text-cyan-700' : 'text-gray-600 hover:bg-gray-100' }}">{{ __('ui.locale.switch_to_en') }}</a>
                            </div>
                            @php $unreadCount = Auth::user()->unreadNotifications()->count(); @endphp
                            <a href="{{ route('member.notifications.index') }}" class="relative p-2 text-gray-500 hover:text-cyan-600 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                @if($unreadCount > 0)
                                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                                @endif
                            </a>
                            <div class="text-sm text-gray-600">
                                {{ now()->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Alpine.js -->
        <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        @stack('scripts')
    </body>
</html>
