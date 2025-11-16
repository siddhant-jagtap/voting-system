<x-layout>
    <div class="flex justify-center">
        <div class="flex min-h-full flex-col justify-center px-5 py-5 lg:px-8 border-2 border-solid border-indigo-500">
            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <img
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTs3DwkXg7sFa9vnh7v7utZ6_H_XXjzbIKJa7hwD1kkw9804oUsZRz4y0KwEsk83gJQ1qc&usqp=CAU"
                    alt="Your Company" class="mx-auto h-20 w-auto "/>
                <h2 class="mt-3 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Sign in to your account</h2>
            </div>

            <div class="mt-1 sm:mx-auto sm:w-full sm:max-w-sm">
                <form action="/auth/signup" method="POST" class="space-y-6">
                    @csrf
                    <x-form-field>
                        <x-form-label for="first_name">First Name</x-form-label>
                        <x-form-input id="first_name" type="first_name" name="first_name"/>
                        <x-form-error name="first_name"></x-form-error>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="last_name">Last Name</x-form-label>
                        <x-form-input id="last_name" type="last_name" name="last_name"/>
                        <x-form-error name="last_name"></x-form-error>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="email">Email</x-form-label>
                        <x-form-input id="email" type="email" name="email"/>
                        <x-form-error name="email"></x-form-error>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="password">Password</x-form-label>
                        <x-form-input id="password" type="password" name="password"/>
                        <x-form-error name="password"></x-form-error>
                    </x-form-field>

                    <x-form-button type="submit">Register</x-form-button>
                    <div class="text-sm">
                        <a href="#"
                           class="font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">Forgot
                            password?</a>
                    </div>
                </form>
            </div>
        </div>

    </div>

</x-layout>
