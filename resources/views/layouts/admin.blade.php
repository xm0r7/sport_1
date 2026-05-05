<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Dashboard') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside class="w-64 bg-gray-800 text-white p-4 space-y-4">
            <h2 class="text-xl font-bold">{{ __('Dashboard') }}</h2>

            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block hover:text-yellow-300">{{ __('Dashboard') }}</a>
                <a href="{{ route('admin.employees.index') }}" class="block hover:text-yellow-300">{{ __('Employees') }}</a>
                <a href="{{ route('admin.users.index') }}" class="block hover:text-yellow-300">{{ __('Users') }}</a>
                <a href="{{ route('admin.activity-logs.index') }}" class="block hover:text-yellow-300">{{ __('Activity Log') }}</a>
            </nav>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

    </div>

</body>
</html>
