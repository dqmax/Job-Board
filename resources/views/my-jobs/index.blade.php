<x-layout>
    <div class="flex justify-between">
        <x-breadcrumbs class="mb-2 ml-2.5" :links="[
                'My Jobs' => route('my-jobs.index'),
            ]"
        />

        <div class="mr-2.5">
            <x-button href="{{ route('my-jobs.create') }}">
                Add new
            </x-button>
        </div>
    </div>


    @forelse($jobs as $job)
        <x-job-card :job="$job">
            <div class="font-medium text-lg mb-2">
                Applications
            </div>

            @forelse($job->jobApplications as $application)
                <div class="text-xs font-semibold text-slate-500 my-4 justify-between flex items-center">
                    <div>
                        <p>
                            {{ $application->user->name }}
                        </p>

                        <p>
                            Applied: {{ $application->created_at->diffForHumans() }}
                        </p>

                        <a href="{{ Storage::url($application->cv_path) }}" download>
                            Download CV
                        </a>
                    </div>
                    <div class="justify-center">
                        ${{ number_format($application->expected_salary) }}
                    </div>

                </div>
            @empty
                <div class="text-sm mb-4">No applications yet.</div>
            @endforelse

            <div class="flex space-x-2">
                @if(!$job->trashed())
                    <x-button :href="route('my-jobs.edit', $job)" class="btn">Edit</x-button>

                    <form action="{{ route('my-jobs.destroy', $job) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn">Delete</button>
                    </form>
                @endif
            </div>
        </x-job-card>
    @empty
        <div class="rounded-md border border-dashed border-slate-500 p-8 mt-4">
            <div class="text-center font-medium">
                No jobs yet
            </div>
            <div class="text-center">
                Post your first job <a class="text-indigo-500 hover:underline"
                                       href="{{ route('my-jobs.create') }}">here!</a>
            </div>
        </div>
    @endforelse

</x-layout>
