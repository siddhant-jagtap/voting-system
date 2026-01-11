@props(['active' => false ])

<a class="{{ $active ? 'bg-indigo-600 text-white shadow-md' : 'text-gray-500 hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition duration-150" {{ $attributes }}>
    {{ $slot }}
</a>
