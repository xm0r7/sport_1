<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ __('User Details') }}</h1>
                <p class="text-sm text-gray-600 mt-1">{{ __('View Details') }} {{ $user->name }}</p>
            </div>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-sm font-medium rounded-lg transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    {{ __('Edit') }}
                </a>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- User Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-8 text-center">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-purple-600">{{ substr($user->name, 0, 2) }}</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white">{{ $user->name }}</h3>
                        <p class="text-purple-100 mt-1">{{ $user->roles->pluck('name')->first() ?? __('User') }}</p>
                        <div class="mt-4">
                            <x-badge :type="$user->status === 'active' ? 'success' : 'danger'">
                                {{ $user->status === 'active' ? __('Active') : __('Inactive') }}
                            </x-badge>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                                <span class="text-gray-600">{{ $user->email }}</span>
                            </div>
                            
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0V6a2 2 0 012-2h4a2 2 0 012 2v1m-6 0h8m-8 0H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-2"/>
                                </svg>
                                <span class="text-gray-600">{{ $user->roles->pluck('name')->first() ?? __('Not Specified') }}</span>
                            </div>
                            
                            <div class="flex items-center text-sm">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-gray-600">{{ __('Member since') }} {{ $user->created_at->format('M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Details -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">{{ __('Detailed Information') }}</h2>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Personal Information -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">{{ __('Personal Information') }}</h3>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">{{ __('Full Name') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->name }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500">{{ __('Email') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->email }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500">{{ __('Email Verification Status') }}</label>
                                    <div class="mt-1">
                                        @if($user->email_verified_at)
                                            <x-badge type="success">{{ __('Verified') }}</x-badge>
                                        @else
                                            <x-badge type="warning">{{ __('Not Verified') }}</x-badge>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- System Information -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">{{ __('System Information') }}</h3>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">{{ __('Role') }}</label>
                                    <div class="mt-1">
                                        <x-badge type="info">
                                            {{ $user->roles->pluck('name')->first() ?? __('Not Specified') }}
                                        </x-badge>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500">{{ __('Status') }}</label>
                                    <div class="mt-1">
                                        <x-badge :type="$user->status === 'active' ? 'success' : 'danger'">
                                            {{ $user->status === 'active' ? __('Active') : __('Inactive') }}
                                        </x-badge>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500">{{ __('User ID') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">#{{ $user->id }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Timestamps -->
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Important Dates') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">{{ __('Created At') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('d/m/Y - h:i A') }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500">{{ __('Last Updated') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('d/m/Y - h:i A') }}</p>
                                </div>

                                @if($user->email_verified_at)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">{{ __('Email Verified At') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->email_verified_at->format('d/m/Y - h:i A') }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex items-center justify-end space-x-4 space-x-reverse">
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                        {{ __('Back to List') }}
                    </a>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        {{ __('Edit User') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
