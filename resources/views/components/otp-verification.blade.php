<x-layout>
    <div class="w-full h-screen flex items-start justify-center">
        <form class="bg-white shadow-lg border rounded-lg p-6 w-full max-w-sm space-y-5">
            @csrf

            <h2 class="text-xl font-semibold text-gray-800 text-center">
                Enter your OTP
            </h2>

            <div class="space-y-2">
                <x-form-label class="text-sm font-medium text-gray-700">OTP</x-form-label>
                <x-form-input
                    type="text"
                    class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Enter OTP"
                />
            </div>

            <x-form-button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition"
            >
                Submit
            </x-form-button>
        </form>
    </div>
</x-layout>

