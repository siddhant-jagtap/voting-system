<x-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
        <div class="w-full max-w-lg bg-white rounded-xl shadow-lg p-8">

            <!-- Header -->
            <div class="mb-6 text-center">
                <h2 class="text-2xl font-bold text-gray-800">Create Election</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Fill in the details to create a new election
                </p>
            </div>

            <!-- Form -->
            <form action="/createElection" method="POST" class="space-y-5">
                @csrf

                <x-form-field>
                    <x-form-label class="text-gray-700 font-medium">
                        Election Name
                    </x-form-label>
                    <x-form-input
                        placeholder="Enter election name"
                        class="mt-1"
                    />
                </x-form-field>

                <x-form-field>
                    <x-form-label class="text-gray-700 font-medium">
                        Constituency
                    </x-form-label>
                    <x-form-input
                        placeholder="Enter constituency"
                        class="mt-1"
                    />
                </x-form-field>

                <x-form-field>
                    <x-form-label class="text-gray-700 font-medium">
                        Starts At
                    </x-form-label>
                    <x-form-input
                        type="datetime-local"
                        class="mt-1"
                    />
                </x-form-field>

                <x-form-field>
                    <x-form-label class="text-gray-700 font-medium">
                        Ends At
                    </x-form-label>
                    <x-form-input
                        type="datetime-local"
                        class="mt-1"
                    />
                </x-form-field>

                <!-- Submit Button -->
                <div class="pt-4">
                    <x-form-button
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200"
                    >
                        Create Election
                    </x-form-button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
