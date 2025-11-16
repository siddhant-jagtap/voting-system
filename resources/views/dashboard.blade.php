<x-layout>
    <div class="flex justify-between items-center">
        <div class="border p-2">
            <p>Total Voters Registered</p>
            <h6 class="text-center">{{ $totalNumberOfVotersRegistered ?? 'N/A' }}</h6>
        </div>
        <div class="border p-2">
            <p>Total Positions / Posts</p>
            <h6 class="text-center">{{ $TotalNumberOfPostions ?? 'N/A' }}</h6>
        </div>
        <div class="border p-2">
            <p>Total Candidates Registered</p>
            <h6 class="text-center">{{ $totalNumberOfRegisteredCandidates ?? 'N/A' }}</h6>
        </div>
        <div class="border p-2">
            <p>Total Votes Cast</p>
            <h6 class="text-center">{{ $totalCountOfVotesCast ?? 'N/A' }}</h6>
        </div>
        <div class="border p-2">
            <p>Voting Percentage</p>
            <h6 class="text-center">{{ $TotalNumberOfVotingPercentage ?? 'N/A' }}</h6>
        </div>
    </div>
</x-layout>
