<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" class="card-body flex flex-col gap-5 p-10" action="{{ route('login') }}">
        @csrf
        <div class="text-center mb-2.5">
            <h3 class="text-lg font-medium text-gray-900 leading-none mb-2.5">
                Sign in
            </h3>
            <div class="flex items-center justify-center font-medium">
                <span class="text-2sm text-gray-700 me-1.5">
                Need an account?
                </span>
                <a class="text-2sm link" href="{{ route('register') }}">
                Sign up
                </a>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="border-t border-gray-200 w-full">
            </span>
            <span class="text-2xs text-gray-500 font-medium uppercase">
                Or
            </span>
            <span class="border-t border-gray-200 w-full">
            </span>
        </div>
        <div class="flex flex-col gap-1">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full input" placeholder="email@email.com" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="flex flex-col gap-1">
            <!-- <div class="flex items-center justify-between gap-1">
                <x-input-label for="password" :value="__('Password')" />
                <a class="text-2sm link shrink-0" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            </div> -->
            <x-input-label for="password" :value="__('password')" />
            <x-text-input id="password" class="block mt-1 w-full input"
                type="password"
                name="password"
                placeholder="Enter Password"
                required autocomplete="current-password" />
        </div>
        <div class="block mt-2">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>
        <button class="btn btn-primary flex justify-center grow">
            {{ __('Log in') }}
        </button>
    </form>
</x-guest-layout>
