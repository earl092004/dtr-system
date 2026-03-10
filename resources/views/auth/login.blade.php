<x-guest-layout>
    <!-- Session Status -->
    @if(session('status'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg text-sm">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="block text-sm font-semibold text-gray-700 mb-2" />
            <x-text-input id="email" class="input-field w-full px-4 py-2.5 rounded-lg focus:outline-none" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Enter your email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="block text-sm font-semibold text-gray-700 mb-2" />
            <x-text-input id="password" class="input-field w-full px-4 py-2.5 rounded-lg focus:outline-none" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="w-4 h-4 text-gray-900 rounded focus:ring-2 focus:ring-gray-300 cursor-pointer" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 hover:text-gray-900 transition-colors" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2.5 rounded-lg transition-colors mt-6">
            {{ __('Log In') }}
        </button>
    </form>

    <!-- Register Link -->
    <div class="mt-6 text-center border-t border-gray-200 pt-6">
        <p class="text-gray-600 text-sm">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-gray-900 font-semibold hover:underline">
                Register here
            </a>
        </p>
    </div>
</x-guest-layout>
