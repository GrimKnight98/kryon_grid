@php
    $fullName = Auth::user()->name;
    $nameParts = explode(' ',$fullName);
    $firstName = $nameParts[0];
    $userType = Auth::user()->user_type;
@endphp
<x-app-layout>
    {{-- header --}}
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Welcome : {{ $firstName }}, {{ $userType === 'admin' ? 'Administrator':'Customer' }}
            </h2>
        </div>
    </x-slot>
    {{-- body --}}
    <x-section>
        <x-panel>
            {{-- Inicio toast --}}
            @if (session('success'))
                <x-confirmation-toast/>
            @endif
            {{-- end toast --}}
                        <div
                class="flex bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                {{-- filter side --}}
                <div class="w-1/4 p-4 border-r border-gray-300 dark:border-gray-700">
                    <h2 class="text-lg font-bold mb-4">
                        Filters
                    </h2>
                    <div>
                        <form action="{{ route('admin.users.index') }}" method="get" class="space-y-4">
                            <input type="text" name="name" value="{{ request('role_name') }}" placeholder="Search by name" class="w-full p-2 rounded border dark:bg-gray-800 dark:border-gray-600">
                            <input type="text" name="email" value="{{ request('role_code') }}" placeholder="Search by email" class="w-full p-2 rounded border dark:bg-gray-800 dark:border-gray-600">
                            <select name="user_type" class="w-full p-2 rounded border dark:bg-gray-800 dark:border-gray-600">
                                <option value="">Todos los roles</option>
                                <option value="admin">Administrador</option>
                                <option value="customer">Customer</option>
                            </select>
                            <button type="submit"
                                class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-600">
                                Filter
                            </button>
                            <a href="{{ route('admin.users.index') }}"
                                class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition duration-200 ease-in-out text-center inline-block">
                                Clear filters
                            </a>
                        </form>
                    </div>
                </div>
                {{-- table side --}}

            </div>
        </x-panel>
    </x-section>
</x-app-layout>
