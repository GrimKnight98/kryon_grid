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
                Welcome : {{ $firstName }}, {{ $userType === 'admin' ? 'Administrator':'Customer' }}
            </h2>
        </div>
    </x-slot>
    <x-section>
        <x-panel>
           <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Grid de estadísticas -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                <!-- Card: Usuarios -->
                <div class="flex flex-col items-center justify-center p-8 rounded-2xl shadow bg-white dark:bg-gray-800
            border-2 border-blue-500 dark:border-blue-400 transition">
                    <!-- Icono -->
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-10 h-10 text-blue-500 dark:text-blue-400 mb-3"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-6a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                    <!-- Número -->
                    <p class="text-5xl font-extrabold text-gray-900 dark:text-gray-100">
                        {{ $users }}
                    </p>
                    <!-- Título -->
                    <h3 class="mt-2 text-base font-medium text-gray-500 dark:text-gray-400">
                        Users
                    </h3>
                </div>

                <!-- Card: Posts -->
                <div class="flex flex-col items-center justify-center p-8 rounded-2xl shadow bg-white dark:bg-gray-800
            border-2 border-green-500 dark:border-green-400 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-10 h-10 text-green-500 dark:text-green-400 mb-3"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 20h9M12 4h9M4 9h16M4 15h16" />
                    </svg>
                    <p class="text-5xl font-extrabold text-gray-900 dark:text-gray-100">
                       10
                    </p>
                    <h3 class="mt-2 text-base font-medium text-gray-500 dark:text-gray-400">
                        Roles
                    </h3>
                </div>

                <!-- Card: Categorías -->
                <div class="flex flex-col items-center justify-center p-8 rounded-2xl shadow bg-white dark:bg-gray-800
            border-2 border-purple-500 dark:border-purple-400 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-10 h-10 text-purple-500 dark:text-purple-400 mb-3"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 7h18M3 12h18M3 17h18" />
                    </svg>
                    <p class="text-5xl font-extrabold text-gray-900 dark:text-gray-100">
                        10
                    </p>
                    <h3 class="mt-2 text-base font-medium text-gray-500 dark:text-gray-400">
                        Groups
                    </h3>
                </div>

                <!-- Card: Etiquetas -->
                <div class="flex flex-col items-center justify-center p-8 rounded-2xl shadow bg-white dark:bg-gray-800
            border-2 border-orange-500 dark:border-orange-400 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-10 h-10 text-orange-500 dark:text-orange-400 mb-3"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 7h10v10H7z" />
                    </svg>
                    <p class="text-5xl font-extrabold text-gray-900 dark:text-gray-100">
                        10
                    </p>
                    <h3 class="mt-2 text-base font-medium text-gray-500 dark:text-gray-400">
                        Apps
                    </h3>
                </div>

            </div>
        </div>
    </div>
        </x-panel>
    </x-section>
</x-app-layout>
