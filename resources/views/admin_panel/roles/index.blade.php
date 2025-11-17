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
        {{-- Pnale o donde se renderiza el contenido --}}
        <x-panel>
            {{-- Inicio toast --}}
            @if (session('success'))
                <x-confirmation-toast/>
            @endif
            {{-- end toast --}}
            {{-- Panel de busquedfa y tabla --}}
            <div class="flex bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                {{-- filter side --}}
                <div class="w-1/4 p-4 border-r border-gray-300 dark:border-gray-700">
                    <h2 class="text-lg font-bold mb-4">
                        Filters
                    </h2>
                    <div>
                        <form action="{{ route('admin.roles.index') }}" method="get" class="space-y-4">
                            <input type="text" name="role_name" value="{{ request('role_name') }}" placeholder="Search by name" class="w-full p-2 rounded border dark:bg-gray-800 dark:border-gray-600">
                            <input type="text" name="role_code" value="{{ request('role_code') }}" placeholder="Search by role code" class="w-full p-2 rounded border dark:bg-gray-800 dark:border-gray-600">
                            <button type="submit"
                                class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-600">
                                Filter
                            </button>
                            <a href="{{ route('admin.roles.index') }}"
                                class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition duration-200 ease-in-out text-center inline-block">
                                Clear filters
                            </a>


                            {{-- <button type="reset"
                                class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">
                                Clear Filters
                            </button> --}}
                        </form>
                    </div>
                </div>
                {{-- table side --}}
                <div class="flex-1 p-6 overflow-y-auto">
                    <div class="flex justify-between items-center mb-4">
                        {{-- Titutlo de la tabla --}}
                        <h2 class="text-lg font-bold mb-4">Roles</h2>
                        {{-- componente que cntiene boton y formulario create roles --}}
                        <x-m_roles.create-dialog/>
                    </div>
                    {{-- table --}}
                    <table class="w-full table-auto border-collapse">
                        <thead class="bg-gray-200 dark:bg-gray-700">
                            <tr>
                                <th class="p-2 text-left">Name</th>
                                <th class="p-2 text-left">Code</th>
                                <th class="p-2 text-left">Created at</th>
                                <th class="p-2 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                <tr class="border-b border-gray-300 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800">
                                    <th class="p-2 text-left">{{ $role->role_name }}</th>
                                    <th class="p-2 text-left">{{ $role->role_code }}</th>
                                    <th class="p-2 text-left">{{ $role->created_at }}</th>
                                    <th class="p-2 text-left">actions</th>
                                </tr>
                            @empty
                                <tr class="border-b border-gray-300 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800">
                                    <th class="p-2 text-left">No data yet</th>
                                    <th class="p-2 text-left">No data yet</th>
                                    <th class="p-2 text-left">No data yet</th>
                                    <th class="p-2 text-left">No data yet</th>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <!-- Enlaces de paginación -->
                    <div class="mt-6">
                       {{ $roles->links() }}
                    </div>
                </div>
            </div>

        </x-panel>
    </x-section>
</x-app-layout>
