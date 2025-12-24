<x-guest-layout>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="max-w-md mx-auto p-6 rounded-4 shadow-lg bg-gradient-to-r from-indigo-500 via-blue-500 to-green-400 text-white">
        <h2 class="text-2xl font-bold mb-6 text-center">Sign in to JobFinder</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            
            <div class="mb-4">
                <x-input-label for="email" :value="__('Email')" class="text-white font-semibold" />
                <x-text-input id="email" class="block mt-1 w-full rounded-pill shadow-sm text-black" 
                              type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-yellow-200" />
            </div>

            
            <div class="mb-4">
                <x-input-label for="password" :value="__('Password')" class="text-white font-semibold" />
                <x-text-input id="password" class="block mt-1 w-full rounded-pill shadow-sm text-black"
                              type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-yellow-200" />
            </div>

            
            <div class="block mt-4 text-white">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" 
                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-300" 
                           name="remember">
                    <span class="ms-2 text-sm">Keep me signed in</span>
                </label>
            </div>

        
            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-yellow-200 hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-300" 
                       href="{{ route('password.request') }}">
                        Forgot your JobFinder password?
                    </a>
                @endif

                <x-primary-button class="ms-3 rounded-pill px-6 fw-semibold bg-yellow-400 hover:bg-yellow-500 text-black">
                    Sign in
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>