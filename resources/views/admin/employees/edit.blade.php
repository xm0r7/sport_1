<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            {{ __('Edit Employee') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow sm:rounded-lg p-6">

            @if ($errors->any())
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                    <ul class="list-disc pr-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.employees.update', $employee->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block mb-1">{{ __('First Name') }}</label>
                        <input type="text" name="first_name"
                               value="{{ $employee->first_name }}"
                               class="w-full border px-3 py-2 rounded" required>
                    </div>

                    <div>
                        <label class="block mb-1">{{ __('Last Name') }}</label>
                        <input type="text" name="last_name"
                               value="{{ $employee->last_name }}"
                               class="w-full border px-3 py-2 rounded" required>
                    </div>

                    <div>
                        <label class="block mb-1">{{ __('Email') }}</label>
                        <input type="email" name="email"
                               value="{{ $employee->email }}"
                               class="w-full border px-3 py-2 rounded" required>
                    </div>

                    <div>
                        <label class="block mb-1">{{ __('Phone') }}</label>
                        <input type="text" name="phone"
                               value="{{ $employee->phone }}"
                               class="w-full border px-3 py-2 rounded">
                    </div>

                    <div>
                        <label class="block mb-1">{{ __('Position') }}</label>
                        <input type="text" name="position"
                               value="{{ $employee->position }}"
                               class="w-full border px-3 py-2 rounded">
                    </div>

                    <div>
                        <label class="block mb-1">{{ __('Salary') }}</label>
                        <input type="number" name="salary"
                               value="{{ $employee->salary }}"
                               class="w-full border px-3 py-2 rounded">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block mb-1">{{ __('Status') }}</label>
                        <select name="status" class="w-full border px-3 py-2 rounded">
                            <option value="active" {{ $employee->status == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                            <option value="inactive" {{ $employee->status == 'inactive' ? 'selected' : '' }}>{{ __('Suspended') }}</option>
                        </select>
                    </div>

                </div>

                <div class="flex justify-between mt-6">
                    <a href="{{ route('admin.employees.index') }}"
                       class="px-4 py-2 bg-gray-600 text-white rounded">
                        {{ __('Back') }}
                    </a>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded">
                        {{ __('Save Changes') }}
                    </button>
                </div>

            </form>

        </div>

    </div>

</x-app-layout>
