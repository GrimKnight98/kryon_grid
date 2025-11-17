@php
    $fullName = Auth::user()->name;
    $nameParts = explode(' ',$fullName);
    $firstName = $nameParts[0];
    $userType = Auth::user()->user_type;
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Bienvenido: {{ $firstName }}, {{ $userType === 'admin' ? 'Administrator':'Customer' }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6" x-data="{ tab: 'dashboard' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Tabs -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-4">
                <nav class="flex space-x-4 border-b border-gray-200 dark:border-gray-600">
                    <button
                        :class="tab === 'dashboard' ? 'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-300 hover:text-gray-700 dark:hover:text-gray-100'"
                        @click="tab = 'dashboard'"
                        class="px-3 py-2 font-medium">
                        Dashboard
                    </button>
                    <button
                        :class="tab === 'tasks' ? 'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-300 hover:text-gray-700 dark:hover:text-gray-100'"
                        @click="tab = 'tasks'"
                        class="px-3 py-2 font-medium">
                        Tasks
                    </button>
                    <button
                        :class="tab === 'projects' ? 'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-300 hover:text-gray-700 dark:hover:text-gray-100'"
                        @click="tab = 'projects'"
                        class="px-3 py-2 font-medium">
                        Projects
                    </button>
                    <button
                        :class="tab === 'users' ? 'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-300 hover:text-gray-700 dark:hover:text-gray-100'"
                        @click="tab = 'users'"
                        class="px-3 py-2 font-medium">
                        Users
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <!-- Dashboard -->
                <div x-show="tab === 'dashboard'" class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Dashboard Overview</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                        <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">
                            <p class="font-semibold text-gray-700 dark:text-gray-200">Analytics</p>
                        </div>
                        <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">
                            <p class="font-semibold text-gray-700 dark:text-gray-200">Reports</p>
                        </div>
                        <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">
                            <p class="font-semibold text-gray-700 dark:text-gray-200">Users</p>
                        </div>
                        <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">
                            <p class="font-semibold text-gray-700 dark:text-gray-200">Settings</p>
                        </div>
                    </div>
                </div>

                <!-- Tasks -->
                <div x-show="tab === 'tasks'" class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Tasks List</h3>
                    <ul class="space-y-2">
                        <li class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">Task 1</li>
                        <li class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">Task 2</li>
                        <li class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">Task 3</li>
                    </ul>
                </div>

                <!-- Projects -->
                <div x-show="tab === 'projects'" class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Projects</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">Project Alpha</div>
                        <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">Project Beta</div>
                        <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">Project Gamma</div>
                    </div>
                </div>

                <!-- Users -->
                <div x-show="tab === 'users'" class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Users</h3>
                    <ul class="space-y-2">
                        <li class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">User 1</li>
                        <li class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">User 2</li>
                        <li class="bg-gray-100 dark:bg-gray-700 p-4 rounded shadow">User 3</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
