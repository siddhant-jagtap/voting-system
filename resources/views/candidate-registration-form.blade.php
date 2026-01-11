<x-layout>
    <div class="flex justify-center w-full my-8">
        <form action="/candidateRegistration" method="POST" class="bg-white p-8 rounded-xl shadow-2xl max-w-lg w-full border border-gray-100">
            @csrf

            <h2 class="text-2xl font-bold text-gray-800 tracking-tight border-b-2 border-indigo-500 pb-3 mb-6 text-center">
                Candidate Registration Form
            </h2>

            <div class="grid grid-cols-1 gap-y-4">

                <x-form-field name="name">
                    <x-form-label for="name">Full Name</x-form-label>
                    <x-form-input id="name" name="name" placeholder="Enter full name"></x-form-input>
                </x-form-field>

                <x-form-field name="gender">
                    <x-form-label for="gender">Gender</x-form-label>
                    <x-form-input id="gender" name="gender" placeholder="Male, Female, or Other"></x-form-input>
                </x-form-field>

                <x-form-field name="phone_number">
                    <x-form-label for="phone_number">Phone Number</x-form-label>
                    <x-form-input id="phone_number" name="phone_number" type="tel" placeholder="e.g., +91 98765 43210"></x-form-input>
                </x-form-field>

                <x-form-field name="email">
                    <x-form-label for="email">Email Address</x-form-label>
                    <x-form-input id="email" name="email" type="email" placeholder="example@domain.com"></x-form-input>
                </x-form-field>

                <x-form-field name="constituency">
                    <x-form-label for="constituency">Constituency</x-form-label>
                    <x-form-input id="constituency" name="constituency" placeholder="e.g., East District 1"></x-form-input>
                </x-form-field>

                <x-form-field name="address">
                    <x-form-label for="address">Residential Address</x-form-label>
                    <x-form-input id="address" name="address" placeholder="Full residential address"></x-form-input>
                </x-form-field>

                <div class="mt-4">
                    <x-form-button type="submit">Register Candidate</x-form-button>
                </div>

            </div>
        </form>
    </div>
</x-layout>
