<div x-data="roleForm()" x-init="roleForm()">
    <button @click="showCreate = true" class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-lg bg-green-500 text-white hover:bg-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Create Role
    </button>

    {{-- modal --}}
    <div x-show="showCreate"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
        style="display: none;"
        >
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
               Add a new role to this system!
            </h2>
            {{-- espacio para compnente user form --}}

                <x-m_roles.create-form :action="route('admin.roles.store')"/>

            {{-- Footer --}}

        </div>
    </div>
</div>
