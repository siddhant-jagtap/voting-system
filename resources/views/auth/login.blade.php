<x-layout>
    <div class="flex justify-center ">
        <div class="flex min-h-full flex-col justify-center px-2 py-6 lg:px-8 border-solid border-2 border-indigo-500 w-72">
            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <img
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTs3DwkXg7sFa9vnh7v7utZ6_H_XXjzbIKJa7hwD1kkw9804oUsZRz4y0KwEsk83gJQ1qc&usqp=CAU"
                    alt="Your Company" class="mx-auto h-20 w-auto "/>
                <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Log your account</h2>
            </div>

            <div class="mt-2 sm:mx-auto sm:w-full sm:max-w-sm">
                <form action="/auth/login" method="POST" class="space-y-6">
                    @csrf
                    <x-form-field>
                        <x-form-label for="email">Email</x-form-label>
                        <x-form-input id="email" type="email" :value="old('email')" name="email"/>
                        <x-form-error name="email"></x-form-error>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="password">Password</x-form-label>
                        <x-form-input id="password" type="password" name="password"/>
                        <x-form-error name="password"></x-form-error>
                    </x-form-field>

                    <x-form-button type="submit">Login</x-form-button>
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
