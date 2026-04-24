<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Training Notes') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Notes about your members and sessions') }}</p>
            </div>
            <a href="{{ route('coach.notes.create') }}" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                + {{ __('Add Note') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Notes List -->
        <div class="space-y-4">
            @forelse($notes as $note)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-amber-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-semibold">{{ substr($note->member->first_name, 0, 1) }}{{ substr($note->member->last_name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $note->member->full_name }}</p>
                                    @if($note->trainingSession)
                                        <p class="text-xs text-gray-500">{{ __('Session') }}: {{ $note->trainingSession->title }} ({{ $note->trainingSession->date->format('M d, Y') }})</p>
                                    @endif
                                </div>
                            </div>
                            <span class="text-xs text-gray-400">{{ $note->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="mt-3 pl-13">
                            <p class="text-sm text-gray-700 bg-gray-50 rounded-lg p-3">{{ $note->note }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                    <p class="text-gray-500">{{ __('No training notes yet') }}</p>
                    <a href="{{ route('coach.notes.create') }}" class="mt-2 inline-block text-orange-600 hover:text-orange-800 font-medium text-sm">{{ __('Add your first note') }}</a>
                </div>
            @endforelse
        </div>

        @if($notes->hasPages())
            <div class="mt-4">
                {{ $notes->links() }}
            </div>
        @endif
    </div>
</x-coach-layout>
