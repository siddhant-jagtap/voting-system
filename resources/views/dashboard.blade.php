<x-layout>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 p-4">

        <div class="bg-white border-l-4 border-indigo-500 rounded-xl shadow-lg hover:shadow-xl transition duration-300 p-6 flex flex-col justify-between">
            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Voters Registered</p>
            <h6 class="text-3xl font-extrabold text-indigo-800 mt-2 text-center">
                {{ $totalNumberOfVotersRegistered ?? 'N/A' }}
            </h6>
        </div>

        <div class="bg-white border-l-4 border-green-500 rounded-xl shadow-lg hover:shadow-xl transition duration-300 p-6 flex flex-col justify-between">
            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Positions / Posts</p>
            <h6 class="text-3xl font-extrabold text-green-800 mt-2 text-center">
                {{ $TotalNumberOfPostions ?? 'N/A' }}
            </h6>
        </div>

        <div class="bg-white border-l-4 border-yellow-500 rounded-xl shadow-lg hover:shadow-xl transition duration-300 p-6 flex flex-col justify-between">
            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Candidates Registered</p>
            <h6 class="text-3xl font-extrabold text-yellow-800 mt-2 text-center">
                {{ $totalNumberOfRegisteredCandidates ?? 'N/A' }}
            </h6>
        </div>

        <div class="bg-white border-l-4 border-red-500 rounded-xl shadow-lg hover:shadow-xl transition duration-300 p-6 flex flex-col justify-between">
            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Votes Cast</p>
            <h6 class="text-3xl font-extrabold text-red-800 mt-2 text-center">
                {{ $totalCountOfVotesCast ?? 'N/A' }}
            </h6>
        </div>

        <div class="bg-white border-l-4 border-teal-500 rounded-xl shadow-lg hover:shadow-xl transition duration-300 p-6 flex flex-col justify-between">
            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Voting Percentage</p>
            <h6 class="text-3xl font-extrabold text-teal-600 mt-2 text-center">
                {{ $TotalNumberOfVotingPercentage ?? 'N/A' }}
            </h6>
        </div>

    </div>
</x-layout>
