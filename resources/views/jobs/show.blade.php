<x-layout>
    <x-breadcrumbs :$job class="mb-2 ml-2.5"
       :links="[
            'Jobs' => route('jobs.index'),
            $job->title => route('jobs.show', $job)
        ]"
    />

    <x-job-card :$job>
        <div class="text-sm text-slate-500 mb-4">
            {!! nl2br(e($job->description)) !!}
        </div>

        @can('apply', $job)
            <x-button :href="route('job.application.create', $job)">
                Apply
            </x-button>
        @else
            <div class="text-center text-slate-500 font-semibold text-sm">You already applied to this job</div>
        @endcan
    </x-job-card>

    @if(count($job->employer->jobs) - 1 )
        <x-card>
            <div class="mb-4 font-medium text-lg"> More {{ $job->employer->company_name }} jobs</div>

            @foreach($job->employer->jobs as $otherJob)
                @if ($otherJob->id !== $job->id)
                    <div class="mb-4 flex justify-between ">
                        <div class="items-center ">
                            <a href="{{ route('jobs.show', $otherJob) }}"  class="font-medium text-md">{{ $otherJob->title }}</a>
                            <div class="text-xs text-slate-500">{{ $otherJob->created_at->diffForHumans() }}</div>
                        </div>

                        <div class="text-slate-500">${{ number_format($otherJob->salary) }}</div>
                    </div>
                @endif
            @endforeach
        </x-card>
    @endif

</x-layout>
