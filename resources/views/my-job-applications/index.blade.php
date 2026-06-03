
<x-layout>

    <x-breadcrumbs class="mb-2 ml-2.5"
                   :links="[
            'Jobs' => route('jobs.index'),
            'Applications' => url()->current()
        ]"
    />

    @forelse($applications as $application)
        <x-job-card :job="$application->job">
            <div class="text-xs font-semibold text-slate-500 mb-4 justify-between flex">
                <div>
                    <p>
                        Applied: {{$application->created_at->diffForHumans()}}
                    </p>

                    <p>
                        Other  {{ Str::plural('applicant', $application->job->job_applications_count - 1)}}
                        {{ $application->job->job_applications_count - 1  }}
                    </p>

                    <p>
                        Your asking salary {{ number_format($application->expected_salary) }}
                    </p>

                    <p>
                        Average asking salary {{ number_format($application->job->job_applications_avg_expected_salary) }}
                    </p>
                </div>

                <div class="flex items-center">
                    <form action="{{ route('my-job-applications.destroy', $application) }}" method="POST" >
                        @csrf
                        @method('DELETE')

                        <button class="btn">Cancel</button>
                    </form>
                </div>
            </div>

        </x-job-card>
    @empty
        <div class="border-md p-8 rounded-md border border-dashed mt-4 border-slate-500">
            <div class="text-center font-medium">
                There is no applications yet.
            </div>
            <div class="text-center">
                Go find some jobs <a class="font-semibold text-blue-700" href="{{ route('jobs.index') }}">here</a>!
            </div>
        </div>
    @endforelse

</x-layout>
