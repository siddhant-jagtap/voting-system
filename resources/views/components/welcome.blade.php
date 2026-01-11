<x-layout>
    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight border-b-2 border-indigo-400 pb-2">
        👋 Welcome, <span class="text-indigo-600">{{ auth()->user()->first_name ?? 'Bhai' }}</span> to the Voting System
    </h1>
</x-layout>
