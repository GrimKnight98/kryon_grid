<div
    x-data="modalComponent()"
    x-show="isOpen"
    x-on:keydown.escape.window="close()"
    x-cloak
    class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50"
>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-11/12 md:w-1/3 p-6 relative">
        <!-- Botón de cerrar -->
        <button @click="close()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
            ✕
        </button>

        <!-- Título -->
        @if(isset($title))
            <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">{{ $title }}</h2>
        @endif

        <!-- Contenido del modal -->
        {{ $slot }}
    </div>
</div>

<script>
function modalComponent() {
    return {
        isOpen: false,
        open() { this.isOpen = true },
        close() { this.isOpen = false },
        toggle() { this.isOpen = !this.isOpen },
    }
}
</script>
