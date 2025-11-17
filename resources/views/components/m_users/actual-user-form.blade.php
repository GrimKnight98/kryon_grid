@props([
    'action',
    'method' => 'POST',
    'user' => 'null'
    ])

    {{-- inicia form --}}

<form action="{{ $action }}" method="post" class="mt-6 space-y-6">
    @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Name</label>
            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required placeholder="Type user's name" x-model="name">
        </div>
        <div>
            <label for="email" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Email</label>
            <input type="email" name="email" id="email" class="w-full px-4 py-2 border border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm rounded-lg focus:outline-none focus:ring-blue-500" placeholder="user@mail.com" x-model="email">
        </div>
        <div>
            <label for="password" class="block font-medium text-sm text-gray-700 dark:text-gray-300 ">Password</label>
            <input type="password" name="password" id="password" class="w-full px-4 py-2 border border-gray-300  dark:bg-gray-700 dark:text-white shadow-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Type password" x-model="password">
        </div>
        <div>
            <label for="password_confirmation" class="block font-medium text-sm text-gray-700 dark:text-gray-300 ">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-2 border border-gray-300  dark:bg-gray-700 dark:text-white shadow-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Confirm Password" x-model="password_confirmation">
        </div>
        <div>
            <label for="role" class="block font-medium text-sm text-gray-700 dark:text-gray-300 ">Select Role</label>
            <select name="role" id="role" class="mt-1 block w-full rounded-md border border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600">
                <option value="">Select ...</option>
                <option value="admin">Administrator</option>
                <option value="customer">Customer</option>
            </select>
        </div>
    </div>
    <div>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">
            Create
        </button>
        <button type="button" @click="showCreate = false;resetForm()" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-white rounded hover:bg-gray-400">
            Cancel
        </button>
    </div>
</form>
