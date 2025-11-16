<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>{{ $title ?? 'Voting System' }}</title>
</head>
<body class="h-dvh">
<nav class="relative bg-gray-800/50 after:pointer-events-none after:absolute after:inset-x-0 after:bottom-0 after:h-px after:bg-white/10">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
        <div class="relative flex h-16 items-center justify-between">
            <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                <div class="flex shrink-0 items-center">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTs3DwkXg7sFa9vnh7v7utZ6_H_XXjzbIKJa7hwD1kkw9804oUsZRz4y0KwEsk83gJQ1qc&usqp=CAU" alt="Your Company" class="h-8 w-auto" />
                </div>
                <div class="hidden sm:ml-6 sm:block">
                    <div class="flex space-x-4">
                        <x-nav-link href="/dashboard" :active="false" >Dashboard</x-nav-link>
                        <x-nav-link href="/home" :active="false">Home</x-nav-link>
                        <x-nav-link href="/candidate-registration" :active="false">Candidate Registration</x-nav-link>
                        <x-nav-link href="/result" :active="false">Result</x-nav-link>
                        @guest
                            <x-nav-link href="/auth/login" :active="request()->is('login')">Login</x-nav-link>
                            <x-nav-link href="/auth/signup" :active="request()->is('signup')">SignUp</x-nav-link>
                        @endguest

                        @auth
                            <form action="/auth/logout" method="POST" >
                                @csrf
                                <x-form-button>Log out</x-form-button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
<main>
    <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
        {{ $slot }}
    </div>
</main>

</body>
</html>
