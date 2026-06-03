<x-card>
    <div class="mb-4 flex items-center justify-between">
        <div class="font-medium text-lg">{{ $job->title }}</div>
        <div class="text-slate-500 font-bold">${{ number_format($job->salary) }}</div>
    </div>

    <div class="flex justify-between w-full mb-4">
        <div class="flex items-center space-x-4">
            <div>{{ $job->employer->company_name }}</div>
            <div>{{ $job->location }}</div>
            <div class="text-xs text-slate-500">{{ $job->created_at->diffForHumans() }}</div>
            @if($job->trashed())
                <div class="text-xs text-red-500">Deleted</div>
            @endif
        </div>

        <div class="flex text-slate-500 space-x-1 text-xs">
            <x-tag>
                <a href="{{ route('jobs.index', ['experience' => $job->experience]) }}">
                    {{ Str::ucfirst($job->experience) }}
                </a>
            </x-tag>
            <x-tag>
                <a href="{{ route('jobs.index', ['category' => $job->category]) }}">
                    {{ $job->category }}
                </a>
            </x-tag>
        </div>
    </div>

    {{ $slot }}

</x-card>
