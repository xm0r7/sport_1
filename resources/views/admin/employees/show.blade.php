<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            {{ __('ui.employee_page.details_title') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow sm:rounded-lg p-6">

            <h3 class="text-lg font-semibold mb-4">{{ __('ui.employee_page.info_title') }}</h3>

            <div class="space-y-3">

                <div>
                    <strong>{{ __('ui.employee_page.name') }}:</strong>
                    <span>{{ $employee->first_name }} {{ $employee->last_name }}</span>
                </div>

                <div>
                    <strong>{{ __('ui.employee_page.email') }}:</strong>
                    <span>{{ $employee->email }}</span>
                </div>

                <div>
                    <strong>{{ __('ui.employee_page.phone') }}:</strong>
                    <span>{{ $employee->phone ?? '—' }}</span>
                </div>

                <div>
                    <strong>{{ __('ui.employee_page.position') }}:</strong>
                    <span>{{ $employee->position ?? '—' }}</span>
                </div>

                <div>
                    <strong>{{ __('ui.employee_page.salary') }}:</strong>
                    <span>{{ $employee->salary ?? '—' }}</span>
                </div>

                <div>
                    <strong>{{ __('ui.employee_page.status') }}:</strong>
                    <span class="px-2 py-1 rounded text-sm 
                        {{ $employee->status === 'active' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                        {{ $employee->status === 'active' ? __('ui.statuses.active') : __('ui.statuses.inactive') }}
                    </span>
                </div>

                <div>
                    <strong>{{ __('ui.employee_page.role') }} :</strong>
                    <span class="px-2 py-1 bg-gray-200 rounded">
                        {{ $employee->user?->roles->first()->name ?? '—' }}
                    </span>
                </div>

                <div>
                    <strong>{{ __('ui.employee_page.created_at') }}:</strong>
                    <span>{{ $employee->created_at->format('Y-m-d h:i A') }}</span>
                </div>

                <div>
                    <strong>{{ __('ui.employee_page.updated_at') }}:</strong>
                    <span>{{ $employee->updated_at->format('Y-m-d h:i A') }}</span>
                </div>

            </div>

            {{-- أزرار --}}
            <div class="flex justify-between mt-6">

                <a href="{{ route('admin.employees.index') }}"
                    class="px-4 py-2 bg-gray-600 text-white rounded">
                    {{ __('ui.actions.back') }}
                </a>

                <a href="{{ route('admin.employees.edit', $employee->id) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded">
                    {{ __('ui.actions.edit') }}
                </a>

            </div>

        </div>

    </div>

</x-app-layout>
