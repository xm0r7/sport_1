<x-member-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">{{ __('My Documents') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Type') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('File Name') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Size') }}</th>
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
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $doc->created_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('member.documents.download', $doc) }}" class="text-cyan-600 hover:underline">{{ __('Download') }}</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">{{ __('No documents found.') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $documents->links() }}</div>
        </div>
    </div>
</x-member-layout>
