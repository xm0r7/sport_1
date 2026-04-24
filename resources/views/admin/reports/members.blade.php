<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تقرير الأعضاء</h2>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('admin.reports.subscriptions') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الاشتراكات</a>
                <a href="{{ route('admin.reports.payments') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدفوعات</a>
                <a href="{{ route('admin.reports.attendance') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الحضور</a>
                <a href="{{ route('admin.reports.coaches') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدربين</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filters -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.reports.members') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="بحث بالاسم أو الإيميل أو الهاتف"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    >

                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">جميع الحالات</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>

                    <x-primary-button type="submit">بحث</x-primary-button>

                    <a href="{{ route('admin.reports.members') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-center">إعادة تعيين</a>
                </form>
            </div>

            <!-- Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white shadow sm:rounded-lg p-4 text-center">
                    <p class="text-sm text-gray-500">إجمالي الأعضاء</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $members->total() }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-4 text-center">
                    <p class="text-sm text-gray-500">النتائج الحالية</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $members->total() }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-4 text-center">
                    <p class="text-sm text-gray-500">الصفحة</p>
                    <p class="text-2xl font-bold text-gray-700">{{ $members->currentPage() }} / {{ $members->lastPage() }}</p>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-right">
                        <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">الاسم الكامل</th>
                                <th class="px-6 py-3">الإيميل</th>
                                <th class="px-6 py-3">الهاتف</th>
                                <th class="px-6 py-3">الجنس</th>
                                <th class="px-6 py-3">الحالة</th>
                                <th class="px-6 py-3">تاريخ التسجيل</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($members as $member)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium">{{ $member->id }}</td>
                                    <td class="px-6 py-4">{{ $member->full_name }}</td>
                                    <td class="px-6 py-4">{{ $member->email }}</td>
                                    <td class="px-6 py-4">{{ $member->phone }}</td>
                                    <td class="px-6 py-4">{{ $member->gender === 'male' ? 'ذكر' : 'أنثى' }}</td>
                                    <td class="px-6 py-4">
                                        @if ($member->status === 'active')
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">نشط</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">غير نشط</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ $member->created_at->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">لا توجد نتائج</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $members->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
