<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">مستندات العضو - {{ $member->full_name }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.members.documents.create', $member) }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition text-sm">+ رفع مستند</a>
                <a href="{{ route('admin.members.show', $member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-sm">← العودة</a>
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
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">النوع</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">اسم الملف</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحجم</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">رفع بواسطة</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">التاريخ</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">إجراءات</th>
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
                            <td class="px-6 py-4 text-sm flex gap-2">
                                <a href="{{ route('admin.documents.download', $doc) }}" class="text-purple-600 hover:underline">تحميل</a>
                                <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}" onsubmit="return confirm('هل تريد حذف هذا المستند؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">حذف</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">لا توجد مستندات.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $documents->links() }}</div>
        </div>
    </div>
</x-app-layout>
