@props([
    'action',
    'method' => 'POST',
    'user' => 'null'
])
{{-- fomr --}}
<form action="{{ $action }}" method="post" class="mt-6 space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="role_code"class="block font-medium text-sm text-gray-700 dark:text-gray-300"> Role Code</label>
            <input type="text" name="role_code" id="role_code" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required placeholder="Type Role Code" x-model="role_code">
        </div>
        <div>
            <label for="role_name"class="block font-medium text-sm text-gray-700 dark:text-gray-300"> Role Name</label>
            <input type="text" name="role_name" id="role_name" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required placeholder="Type Role Name" x-model="role_name">
        </div>
        <div>
            <label for="role_description" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                Description
            </label>
            <textarea
                name="role_description"
                id="role_description"
                rows="4"
                class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                placeholder="Type Description"
                x-model="role_description"
            ></textarea>
        </div>
        <div>
            <div class="flex items-center space-x-3">
                <label for="status" class="text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                <label class="relative inline-block w-11 h-6 cursor-pointer">

                <input
                    type="checkbox"
                    id="status"
                    name="status"
                        value="1"
                    class="sr-only peer"

                />
                <div class="w-11 h-6 bg-gray-200 rounded-full peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-500
                    dark:bg-gray-700 peer-checked:bg-indigo-600 transition-colors duration-200 ease-in-out"
                ></div>
                <div
                    class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow transform
                    peer-checked:translate-x-5 transition-transform duration-200 ease-in-out"
                ></div>
                </label>
            </div>

        </div>
    </div>
                <div class="flex justify-end gap-2  pt-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">
                    Create
                </button>
                <button type="button" @click="showCreate = false;resetForm()" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-white rounded hover:bg-gray-400">
                    Cancel
                </button>
            </div>
</form>

