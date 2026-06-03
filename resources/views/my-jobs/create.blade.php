<x-layout>

    <x-breadcrumbs class="mb-2 ml-2.5" :links="[
            'My Jobs' => route('my-jobs.index'),
            'Create' => url()->current()
        ]"
    />

    <x-card>
        <form action="{{ route('my-jobs.store') }}" method="POST">
                 <div class="mb-4 grid grid-cols-2 gap-4 ">
                    <div>
                        <x-label for="title">Job Title</x-label>
                        <x-text-input name="title"/>
                    </div>

                    <div>
                        <x-label for="location">Location</x-label>
                        <x-text-input name="location"/>
                    </div>

                    <div class="col-span-2">
                        <x-label for="salary" >Salary</x-label>
                        <x-text-input name="salary" type="number"/>
                    </div>

                    <div class="col-span-2">
                        <x-label for="description" >Description</x-label>
                        <x-text-input name="description" type="textarea"/>
                    </div>

                    <div>
                        <x-label for="experience">Experience</x-label>
                        <x-radio-group name="experience" :value="old('experience')" :options="App\Models\Job::$experience"/>
                    </div>

                    <div>
                        <x-label for="category">Category</x-label>
                        <x-radio-group name="category" :value="old('category')" :options="App\Models\Job::$categories"/>
                    </div>
            </div>

            <button class="btn w-full">Create</button>
        </form>

    </x-card>
</x-layout>
