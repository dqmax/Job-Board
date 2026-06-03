<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-linear-to-r from-blue-200 to-purple-200 text-slate-800 mx-auto mt-10 mb-10 max-w-2xl">
    <nav class="flex justify-between mb-8 text-lg font-medium">
        <ul class="flex justify-between space-x-2 w-full">
            <li>
                <a href="{{ route('jobs.index') }}">Home</a>
            </li>

            @auth
                <li class="text-slate-600 ">
                    <p href="#">{{ auth()->user()->name ?? 'Guest' }}</p>
                </li>

                <div class="flex space-x-4">
                    <li>
                        <a href="{{ route('my-job-applications.index') }}">Applications</a>
                    </li>

                    <li>
                        <a href="{{ route('my-jobs.index') }}">My Jobs</a>
                    </li>

                    <li>
                        <form action="{{ route('auth.destroy') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button>Log out</button>
                        </form>
                    </li>
                </div>
            @else
                @if(!request()->routeIs('auth.create'))
                    <li>
                        <a href="{{ route('auth.create') }}">Log in</a>
                    </li>
                @endif
            @endauth
        </ul>
    </nav>

    <div x-data="{ flash: true }">
        @if( session()->has('error'))
            <div x-show='flash' class="relative my-8 rounded-md border-l-4 border-red-300 bg-red-100 p-4 text-red-700 opacity-75"
                x-init="setTimeout(() => flash = false, 3000)" x-transition.duration.400ms>
                <p class="font-bold">Error!</p>
                <p>{{ session('error') }}</p>
                <x-close-icon/>
            </div>
        @endif
    </div>


    <div x-data="{ flash: true }">
        @if( session()->has('success'))
            <div x-show='flash' class="relative my-8 rounded-md border-l-4 border-green-300 bg-green-100 p-4 text-green-700 opacity-75"
                 x-init="setTimeout(() => flash = false, 3000)" x-transition.duration.400ms>
                <p class="font-bold">Success!</p>
                <p>{{ session('success') }}</p>
                <x-close-icon/>
            </div>
        @endif
    </div>

    {{ $slot }}
</body>
</html>



