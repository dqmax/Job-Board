<x-layout>
    <div>
        <x-breadcrumbs class="mb-2 ml-2.5"
       :links="[ 'Jobs' => route('jobs.index') ]"/>

        <x-card x-data="" >
            <div>
                <form x-ref="filters" id="filtering-form" action="{{ route('jobs.index') }}" method="GET">
                    <div class="mb-4 grid grid-cols-2 gap-4">
                        <div>
                            <x-label for="title">Search</x-label>
                            <x-text-input name="title" placeholder="Search for any text"
                              form-ref="filters"  value="{{ request('title') }}"/>
                        </div>

                        <div>
                            <x-label for="salary" >Salary</x-label>
                            <div class="flex space-x-2">
                                <x-text-input name="from" placeholder="From"
                                  form-ref="filters" value="{{ request('from') }}"/>
                                <x-text-input name="to" placeholder="To"
                                  form-ref="filters"  value="{{ request('to') }}"/>
                            </div>
                        </div>

                        <div>
                            <x-label for="experience">Experience</x-label>
                            <x-radio-group name="experience" :allOptions="true" :options="App\Models\Job::$experience"/>
                        </div>

                        <div>
                            <x-label for="category">Category</x-label>
                            <x-radio-group name="category" :allOptions="true" :options="App\Models\Job::$categories"/>
                        </div>
                    </div>

                    <button class="btn w-full"> Filter </button>
                </form>
            </div>
        </x-card>

        @foreach ($jobs as $job)
            <x-job-card :$job>
                <x-button :href="route('jobs.show', $job)">
                    See
                </x-button>
            </x-job-card>
        @endforeach

    </div>

    <nav>
        {{ $jobs->links() }}
    </nav>
</x-layout>
