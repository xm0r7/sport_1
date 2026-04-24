<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('System Settings') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    
                    @if (session('success'))
                        <x-alert type="success" class="mb-6">
                            {{ session('success') }}
                        </x-alert>
                    @endif

                    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Club Information Section -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Club Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Club Name -->
                                <div>
                                    <label for="club_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Club Name *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="club_name" 
                                        name="club_name" 
                                        value="{{ old('club_name', $settings['club_name']) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('club_name') border-red-500 @enderror"
                                        required
                                    >
                                    @error('club_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Club Phone -->
                                <div>
                                    <label for="club_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                        Phone Number *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="club_phone" 
                                        name="club_phone" 
                                        value="{{ old('club_phone', $settings['club_phone']) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('club_phone') border-red-500 @enderror"
                                        required
                                    >
                                    @error('club_phone')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Club Address -->
                            <div class="mt-6">
                                <label for="club_address" class="block text-sm font-medium text-gray-700 mb-2">
                                    Address *
                                </label>
                                <textarea 
                                    id="club_address" 
                                    name="club_address" 
                                    rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('club_address') border-red-500 @enderror"
                                    required
                                >{{ old('club_address', $settings['club_address']) }}</textarea>
                                @error('club_address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Club Logo -->
                            <div class="mt-6">
                                <label for="club_logo" class="block text-sm font-medium text-gray-700 mb-2">
                                    Club Logo
                                </label>
                                
                                @if($settings['club_logo'])
                                    <div class="mb-4">
                                        <img src="{{ Storage::url($settings['club_logo']) }}" 
                                             alt="Current Logo" 
                                             class="h-20 w-20 object-cover rounded-lg border border-gray-300">
                                        <p class="text-sm text-gray-500 mt-1">Current Logo</p>
                                    </div>
                                @endif
                                
                                <input 
                                    type="file" 
                                    id="club_logo" 
                                    name="club_logo" 
                                    accept="image/*"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('club_logo') border-red-500 @enderror"
                                >
                                <p class="mt-1 text-sm text-gray-500">Upload a new logo (JPEG, PNG, JPG, GIF - Max: 2MB)</p>
                                @error('club_logo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Currency Settings Section -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Currency Settings</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Currency Code -->
                                <div>
                                    <label for="currency" class="block text-sm font-medium text-gray-700 mb-2">
                                        Currency Code *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="currency" 
                                        name="currency" 
                                        value="{{ old('currency', $settings['currency']) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('currency') border-red-500 @enderror"
                                        placeholder="USD"
                                        maxlength="3"
                                        required
                                    >
                                    <p class="mt-1 text-sm text-gray-500">3-letter ISO currency code (e.g., USD, EUR, SAR)</p>
                                    @error('currency')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Currency Symbol -->
                                <div>
                                    <label for="currency_symbol" class="block text-sm font-medium text-gray-700 mb-2">
                                        Currency Symbol *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="currency_symbol" 
                                        name="currency_symbol" 
                                        value="{{ old('currency_symbol', $settings['currency_symbol']) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('currency_symbol') border-red-500 @enderror"
                                        placeholder="$"
                                        maxlength="5"
                                        required
                                    >
                                    <p class="mt-1 text-sm text-gray-500">Symbol to display with amounts (e.g., $, €, ر.س)</p>
                                    @error('currency_symbol')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Subscription Settings Section -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Subscription Settings</h3>
                            
                            <div>
                                <label for="subscription_grace_days" class="block text-sm font-medium text-gray-700 mb-2">
                                    Grace Period (Days) *
                                </label>
                                <input 
                                    type="number" 
                                    id="subscription_grace_days" 
                                    name="subscription_grace_days" 
                                    value="{{ old('subscription_grace_days', $settings['subscription_grace_days']) }}"
                                    class="w-full md:w-1/3 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('subscription_grace_days') border-red-500 @enderror"
                                    min="0"
                                    max="365"
                                    required
                                >
                                <p class="mt-1 text-sm text-gray-500">Number of days members can access after subscription expires</p>
                                @error('subscription_grace_days')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Report Settings Section -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Report Settings</h3>
                            
                            <div class="space-y-6">
                                <!-- Report Header -->
                                <div>
                                    <label for="report_header_text" class="block text-sm font-medium text-gray-700 mb-2">
                                        Report Header Text *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="report_header_text" 
                                        name="report_header_text" 
                                        value="{{ old('report_header_text', $settings['report_header_text']) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('report_header_text') border-red-500 @enderror"
                                        required
                                    >
                                    <p class="mt-1 text-sm text-gray-500">Text displayed at the top of generated reports</p>
                                    @error('report_header_text')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Report Footer -->
                                <div>
                                    <label for="report_footer_text" class="block text-sm font-medium text-gray-700 mb-2">
                                        Report Footer Text *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="report_footer_text" 
                                        name="report_footer_text" 
                                        value="{{ old('report_footer_text', $settings['report_footer_text']) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('report_footer_text') border-red-500 @enderror"
                                        required
                                    >
                                    <p class="mt-1 text-sm text-gray-500">Text displayed at the bottom of generated reports</p>
                                    @error('report_footer_text')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-6 border-t border-gray-200">
                            <button 
                                type="submit" 
                                class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl"
                            >
                                Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>