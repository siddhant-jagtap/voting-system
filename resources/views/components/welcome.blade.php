<x-layout>
    <h1 class="bg-red-500">
        Welcome {{ auth()->user()->first_name ?? 'Bhai' }} to the voting system
    </h1>
</x-layout>
