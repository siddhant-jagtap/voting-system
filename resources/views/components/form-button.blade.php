<div>
    <button {{ $attributes->merge(['class' => 'flex w-full justify-center rounded-lg bg-indigo-600 px-4 py-2 text-base font-semibold text-white shadow-lg hover:bg-indigo-700 transition duration-150 ease-in-out focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500']) }}>
        {{ $slot }}
    </button>
</div>
