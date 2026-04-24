<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Session Attendance') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Manage attendance for your training sessions') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <form method="GET" action="{{ route('coach.attendance.index') }}" class="flex items-center space-x-4">
                <select name="status" class="border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>{{ __('ui.statuses.scheduled') }}</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('ui.statuses.completed') }}</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('ui.statuses.cancelled') }}</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">{{ __('Filter') }}</button>
                @if(request('status'))
                    <a href="{{ route('coach.attendance.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">{{ __('Clear') }}</a>
                @endif
            </form>
        </div>

        <!-- Sessions with attendance -->
        @forelse($sessions as $session)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white">{{ $session->title }}</h3>
                            <p class="text-sm text-orange-100">{{ $session->trainingProgram->name ?? '-' }} • {{ $session->date->format('M d, Y') }} • {{ $session->start_time }} - {{ $session->end_time }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($session->status === 'completed') bg-green-200 text-green-800
                            @elseif($session->status === 'cancelled') bg-red-200 text-red-800
                            @else bg-yellow-200 text-yellow-800 @endif">
                            {{ __('ui.statuses.' . $session->status) }}
                        </span>
                    </div>
                </div>

                @if($session->members->count() > 0)
                    <form method="POST" action="{{ route('coach.attendance.update', $session) }}">
                        @csrf
                        @method('PATCH')
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Member') }}</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Email') }}</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Attendance') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($session->members as $member)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-amber-500 rounded-full flex items-center justify-center">
                                                        <span class="text-white text-xs font-semibold">{{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}</span>
                                                    </div>
                                                    <span class="ml-3 text-sm font-medium text-gray-900">{{ $member->full_name }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $member->email }}</td>
                                            <td class="px-6 py-4">
                                                <select name="attendance[{{ $member->id }}]" class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-orange-500 focus:border-orange-500">
                                                    <option value="pending" {{ $member->pivot->attended === 'pending' ? 'selected' : '' }}>⏳ {{ __('Pending') }}</option>
                                                    <option value="yes" {{ $member->pivot->attended === 'yes' ? 'selected' : '' }}>✅ {{ __('Present') }}</option>
                                                    <option value="no" {{ $member->pivot->attended === 'no' ? 'selected' : '' }}>❌ {{ __('Absent') }}</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors text-sm font-medium">
                                {{ __('Save Attendance') }}
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-6 text-center text-gray-500 text-sm">{{ __('No members in this session') }}</div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                <p class="text-gray-500">{{ __('No sessions found') }}</p>
            </div>
        @endforelse

        @if($sessions->hasPages())
            <div class="mt-4">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>
</x-coach-layout>
