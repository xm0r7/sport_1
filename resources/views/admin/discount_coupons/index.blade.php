<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Discount Coupons') }}</h2>
            <x-primary-button onclick="window.location.href='{{ route('admin.discount-coupons.create') }}'">
                {{ __('Add New Coupon') }}
            </x-primary-button>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif
            @if (session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            <!-- Filters -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.discount-coupons.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="keyword" value="{{ $filters['keyword'] ?? '' }}" placeholder="{{ __('Search by code or description') }}" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">{{ __('All Statuses') }}</option>
                        <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                    </select>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg">{{ __('Search') }}</button>
                        <a href="{{ route('admin.discount-coupons.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">{{ __('Reset') }}</a>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Code') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Type') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Value') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Period') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Usage') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Status') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($coupons as $coupon)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-mono font-semibold text-gray-900">{{ $coupon->code }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $coupon->type === 'percentage' ? __('Percentage') : __('Fixed Amount') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $coupon->type === 'percentage' ? $coupon->value . '%' : number_format($coupon->value, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $coupon->start_date->format('Y-m-d') }} - {{ $coupon->end_date->format('Y-m-d') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($coupon->isValid())
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('Valid') }}</span>
                                        @elseif($coupon->status === 'active')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Expired') }}</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ __('Inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <div class="flex gap-3">
                                            <a href="{{ route('admin.discount-coupons.edit', $coupon) }}" class="text-indigo-600 hover:text-indigo-800">{{ __('Edit') }}</a>
                                            <form method="POST" action="{{ route('admin.discount-coupons.destroy', $coupon) }}" onsubmit="return confirm('{{ __('Are you sure you want to delete this coupon?') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">{{ __('No coupons yet') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-6">
                    {{ $coupons->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
