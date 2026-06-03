<x-layout>

    <x-breadcrumbs class="mb-2 ml-2.5" :links="[
            'My Jobs' => route('my-jobs.index'),
            'Edit' => url()->current()
        ]"
    />

    <x-card>
        <form action="{{ route('my-jobs.update', $job) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="mb-4 grid grid-cols-2 gap-4 ">
                <div>
                    <x-label for="title">Job Title</x-label>
                    <x-text-input name="title" :value="$job->title"/>
                </div>

                <div>
                    <x-label for="location">Location</x-label>
                    <x-text-input name="location" :value="$job->location"/>
                </div>

                <div class="col-span-2">
                    <x-label for="salary" >Salary</x-label>
                    <x-text-input name="salary" type="number" :value="$job->salary"/>
                </div>

                <div class="col-span-2">
                    <x-label for="description" >Description</x-label>
                    <x-text-input name="description" type="textarea" :value="$job->description"/>
                </div>

                <div>
                    <x-label for="experience">Experience</x-label>
                    <x-radio-group name="experience" :value="$job->experience" :options="App\Models\Job::$experience"/>
                </div>

                <div>
                    <x-label for="category">Category</x-label>
                    <x-radio-group name="category" :value="$job->category" :options="App\Models\Job::$categories"/>
                </div>
            </div>

            <button class="btn w-full">Edit</button>
        </form>

    </x-card>
</x-layout>
