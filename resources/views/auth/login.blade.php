<x-layout>
    <div class="flex justify-center w-full my-12">
        <div class="flex flex-col justify-center px-8 py-10 w-full max-w-sm bg-white rounded-xl shadow-2xl border border-gray-100">

            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <img
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTs3DwkXg7sFa9vnh7v7utZ6_H_XXjzbIKJa7hwD1kkw9804oUsZRz4y0KwEsk83gJQ1qc&usqp=CAU"
                    alt="Voting System Logo"
                    class="mx-auto h-12 w-auto rounded-md shadow-inner"
                />
                <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-gray-800">
                    Welcome Back!
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Please log into your account.
                </p>
            </div>

            <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-sm">
                <form action="/auth/login" method="POST" class="space-y-6">
                    @csrf

                    <x-form-field name="email">
                        <x-form-label for="email">Email Address</x-form-label>
                        <x-form-input id="email" type="email" :value="old('email')" name="email" placeholder="you@example.com"/>
                        <x-form-error name="email"></x-form-error>
                    </x-form-field>

                    <x-form-field name="password">
                        <x-form-label for="password">Password</x-form-label>
                        <x-form-input id="password" type="password" name="password" placeholder="Enter your password"/>
                        <x-form-error name="password"></x-form-error>
                    </x-form-field>

                    <div class="text-sm text-right">
                        <a href="#"
                           class="font-medium text-indigo-600 hover:text-indigo-500 transition duration-150">
                            Forgot password?
                        </a>
                    </div>

                    <x-form-button type="submit">Log In</x-form-button>

                    <div class="text-sm text-center pt-2">
                        <span class="text-gray-600">Don't have an account? </span>
                        <a href="/auth/signup"
                           class="font-semibold text-indigo-600 hover:text-indigo-500 transition duration-150">
                            Sign Up
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-layout>
