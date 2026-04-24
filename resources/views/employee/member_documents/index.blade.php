<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Member Documents') }} - {{ $member->full_name }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('employee.members.documents.create', $member) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm">+ {{ __('Upload Document') }}</a>
                <a href="{{ route('employee.members.show', $member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-sm">{{ __('Back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Type') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('File Name') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Size') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Uploaded By') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Date') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Download') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($documents as $doc)
                        <tr>
                            <td class="px-6 py-4 text-sm">{{ $doc->type_name }}</td>
                            <td class="px-6 py-4 text-sm">{{ $doc->original_name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $doc->file_size_formatted }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $doc->uploader?->name ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $doc->created_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('employee.documents.download', $doc) }}" class="text-green-600 hover:underline">{{ __('Download') }}</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">{{ __('No documents found.') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $documents->links() }}</div>
        </div>
    </div>
</x-employee-layout>
