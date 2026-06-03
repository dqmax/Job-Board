<x-layout>

    <div class="text-4xl text-center my-16 font-medium text-slate-600">Sign in to your account</div>

    <x-card class="py-8 px-16">
        <form action="{{ route('auth.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <div class="mb-2 font-semibold">Email</div>
                <x-text-input name="email" value="{{ old('email') }}"/>
            </div>


            <div class="mb-4">
                <label class="mb-2 font-semibold">Password</label>
                <x-text-input name="password" type="password"/>
            </div>


            <div class="flex justify-between mt-8 mb-4 items-center">
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="remember" class="rounded-sm border border-slate-400" >
                    <label class="font-semibold text-sm">Remember me</label>
                </div>
                <a href="#" class="text-indigo-500 hover:underline text-xs font-bold items-center">Forgot password?</a>
            </div>

            <button class="btn w-full">Login</button>

        </form>
    </x-card>

</x-layout>
