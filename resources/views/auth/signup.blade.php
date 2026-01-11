<x-layout>
    <div class="flex justify-center w-full my-8">
        <div class="flex flex-col justify-center px-8 py-10 w-full max-w-md bg-white rounded-xl shadow-2xl border border-gray-100">

            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <img
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTs3DwkXg7sFa9vnh7v7utZ6_H_XXjzbIKJa7hwD1kkw9804oUsZRz4y0KwEsk83gJQ1qc&usqp=CAU"
                    alt="Voting System Logo"
                    class="mx-auto h-12 w-auto rounded-md shadow-inner"
                />
                <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-gray-800">
                    Create Your Account
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Get started with the voting system.
                </p>
            </div>

            <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-sm">
                <form action="/auth/signup" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-form-field name="first_name">
                            <x-form-label for="first_name">First Name</x-form-label>
                            <x-form-input id="first_name" name="first_name" placeholder="John"/>
                            <x-form-error name="first_name"></x-form-error>
                        </x-form-field>

                        <x-form-field name="last_name">
                            <x-form-label for="last_name">Last Name</x-form-label>
                            <x-form-input id="last_name" name="last_name" placeholder="Doe"/>
                            <x-form-error name="last_name"></x-form-error>
                        </x-form-field>
                    </div>

                    <x-form-field name="email">
                        <x-form-label for="email">Email Address</x-form-label>
                        <x-form-input id="email" type="email" name="email" placeholder="john.doe@example.com"/>
                        <x-form-error name="email"></x-form-error>
                    </x-form-field>

                    <x-form-field name="password">
                        <x-form-label for="password">Password</x-form-label>
                        <x-form-input id="password" type="password" name="password" placeholder="Create a password"/>
                        <x-form-error name="password"></x-form-error>
                    </x-form-field>

                    <div class="pt-4">
                        <x-form-button type="submit">Register Account</x-form-button>
                    </div>

                    <div class="text-sm text-center pt-2">
                        <span class="text-gray-600">Already have an account? </span>
                        <a href="/auth/login"
                           class="font-semibold text-indigo-600 hover:text-indigo-500 transition duration-150">
                            Log In
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
