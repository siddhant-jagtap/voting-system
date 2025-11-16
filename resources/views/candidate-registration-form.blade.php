<x-layout>
    <div class="flex justify-center w-full">
        <form action="/candidateRegistration" method="POST" class="bg-violet-300 px-5 py-5 border w-72">
            @csrf
            <h6>Candidate Registration Form</h6>
            <div class="flex flex-col gap-2">
                <x-form-field>
                    <x-form-label for="name">Name</x-form-label>
                    <x-form-input id="name" name="name"></x-form-input>
                </x-form-field>
                <x-form-field>
                    <x-form-label for="gender">Gender</x-form-label>
                    <x-form-input id="gender" name="gender"></x-form-input>
                </x-form-field>
                <x-form-field>
                    <x-form-label for="phone_number">Phone Number</x-form-label>
                    <x-form-input id="phone_number"  name="phone_number"></x-form-input>
                </x-form-field>
                <x-form-field>
                    <x-form-label for="email">Email Address</x-form-label>
                    <x-form-input id="email" type="email"></x-form-input>
                </x-form-field>
                <x-form-field>
                    <x-form-label for="constituency">Constituency</x-form-label>
                    <x-form-input id="constituency" name="constituency"></x-form-input>
                </x-form-field>
                <x-form-field>
                    <x-form-label for="address">Address</x-form-label>
                    <x-form-input id="address" name="address"></x-form-input>
                </x-form-field>
                <x-form-button type="submit">Login</x-form-button>
            </div>
        </form>
    </div>
</x-layout>

