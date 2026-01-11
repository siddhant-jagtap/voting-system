<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>{{ $title ?? 'Voting System' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* Light gray background */
        }
    </style>
</head>
<body class="min-h-screen">

<nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-sm shadow-md border-b border-gray-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative flex h-20 items-center justify-between">

            <div class="flex items-center">
                <div class="flex shrink-0 items-center">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTs3DwkXg7sFa9vnh7v7utZ6_H_XXjzbIKJa7hwD1kkw9804oUsZRz4y0KwEsk83gJQ1qc&usqp=CAU" alt="Voting System Logo" class="h-10 w-auto rounded-md shadow-inner" />
                    <span class="ml-3 text-xl font-bold text-gray-800 tracking-tight hidden sm:block">Voting</span>
                </div>

                <div class="hidden sm:ml-10 sm:block">
                    <div class="flex space-x-2 lg:space-x-4">
                        @guest
                            <x-nav-link href="/auth/login" :active="request()->is('login')">Login</x-nav-link>
                            <x-nav-link href="/auth/signup" :active="request()->is('signup')">Sign Up</x-nav-link>
                        @endguest
                        @auth
                            <x-nav-link href="/dashboard" :active="request()->is('dashboard')" class="text-gray-600 hover:text-indigo-600">Dashboard</x-nav-link>
                            <x-nav-link href="/home" :active="request()->is('home')" class="text-gray-600 hover:text-indigo-600">Home</x-nav-link>
                            <x-nav-link href="/candidateRegistration" :active="request()->is('candidateRegistration')" class="text-gray-600 hover:text-indigo-600">Candidate Registration</x-nav-link>
                            <x-nav-link href="/result" :active="request()->is('result')" class="text-gray-600 hover:text-indigo-600">Result</x-nav-link>
                            @can('admin')
                                    <x-nav-link href="/createElection" class="text-gray-600 hover:text-indigo-600">Create Election</x-nav-link>
                            @endcan
                        @endauth
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                @auth
                    <div class="flex items-center space-x-2">
                        <div class="h-10 w-10 flex items-center justify-center rounded-full bg-indigo-500 text-white font-semibold text-sm shadow-lg ring-2 ring-indigo-300">
                            {{-- Display only the first initial --}}
                            {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}
                        </div>
                        <span class="hidden lg:block text-sm font-medium text-gray-700">{{ auth()->user()->first_name }}</span>
                    </div>

                    <form action="/auth/logout" method="POST" class="ml-4">
                        @csrf
                        {{-- Assuming x-form-button uses a primary button style, otherwise add classes like: bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition --}}
                        <x-form-button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition shadow-md">
                            Log out
                        </x-form-button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="py-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{ $slot }}
    </div>
</main>

</body>
</html>
