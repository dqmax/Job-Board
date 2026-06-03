<x-layout>
    <x-card>
        <form action="{{route('employer.store')}}" method="POST">
            @csrf

            <div class="mb-4">
                <x-label for="company_name">Company Name</x-label>
                <x-text-input name="company_name" />
            </div>

            <button class="btn w-full">Create</button>
        </form>
    </x-card>
</x-layout>







