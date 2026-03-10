<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" class="block text-sm font-semibold text-gray-700 mb-2" />
            <x-text-input id="name" class="input-field w-full px-4 py-2.5 rounded-lg focus:outline-none" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Enter your full name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-600 text-sm" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="block text-sm font-semibold text-gray-700 mb-2" />
            <x-text-input id="email" class="input-field w-full px-4 py-2.5 rounded-lg focus:outline-none" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Enter your email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="block text-sm font-semibold text-gray-700 mb-2" />
            <x-text-input id="password" class="input-field w-full px-4 py-2.5 rounded-lg focus:outline-none" type="password" name="password" required autocomplete="new-password" placeholder="Create a strong password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="block text-sm font-semibold text-gray-700 mb-2" />
            <x-text-input id="password_confirmation" class="input-field w-full px-4 py-2.5 rounded-lg focus:outline-none" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600 text-sm" />
        </div>

        <!-- Register Button -->
        <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2.5 rounded-lg transition-colors mt-6">
            {{ __('Register') }}
        </button>
    </form>

    <!-- Login Link -->
    <div class="mt-6 text-center border-t border-gray-200 pt-6">
        <p class="text-gray-600 text-sm">
            Already have an account?
            <a href="{{ route('login') }}" class="text-gray-900 font-semibold hover:underline">
                Log in here
            </a>
        </p>
    </div>
</x-guest-layout>
