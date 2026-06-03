<x-layout>

    <x-breadcrumbs :$job class="mb-2 ml-2.5"
                   :links="[
            'Jobs' => route('jobs.index'),
            $job->title => route('jobs.show', $job),
            'Apply' => url()->current()
        ]"
    />

    <x-job-card :$job />

    <x-card>
        <div class="font-medium text-lg mb-4">Your Job Application</div>

        <form action="{{ route('job.application.store', $job) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <div class="mb-2 font-medium text-sm">Expected salary</div>
                <x-text-input type="number" name="expected_salary"/>
            </div>

            <div class="mb-4">
                <div class="mb-2 font-medium text-sm">Upload CV</div>
                <x-text-input type="file" name="cv"/>
            </div>

            <button class="btn w-full">Apply</button>
        </form>
    </x-card>
</x-layout>
