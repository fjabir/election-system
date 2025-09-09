<x-guest-layout>
    <h1 class="text-center text-2xl font-bold text-gray-700 mb-6">
        نظام الانتخابات
    </h1>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full border-gray-300 rounded-md focus:border-orange-500 focus:ring-orange-500" 
                          type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                          type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mb-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-orange-600" href="{{ route('password.request') }}" style="visibility: hidden">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <!-- <x-primary-button class="ms-3 bg-orange-500 hover:bg-orange-600 focus:ring-orange-400 text-white px-6 py-2 rounded-lg">
                {{ __('تسجيل الدخول') }}
            </x-primary-button> -->
            <button type="submit" class="ms-3 bg-orange-500 hover:bg-orange-600 focus:ring-orange-400 text-white px-6 py-2 rounded-lg">
                {{ __('تسجيل الدخول') }}
            </button>
        </div>
    </form>
</x-guest-layout>
