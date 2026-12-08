
<x-guest-layout>

    <div class="mb-8 text-center">
        <a href="{{ url('/') }}" class="inline-flex justify-center">
            <img
                src="{{ asset('images/fdtnexa-web-logo.png') }}"
                alt="FDTNexa Engineering Software"
                class="w-64 max-w-full h-auto object-contain"
            >
        </a>

        <h1 class="mt-5 text-2xl font-bold tracking-tight text-slate-800">
            Create Your Account
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Join FDTNexa Engineering Software
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Register Button -->
        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Create Account') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Login Link -->
    <div class="mt-6 pt-5 border-t border-gray-100 text-center">
        <p class="text-sm text-slate-600">
            Already have an account?
            <a
                href="{{ route('login') }}"
                class="font-semibold text-cyan-700 hover:text-cyan-900 underline"
            >
                Log in
            </a>
        </p>

        <p class="mt-5 text-xs text-slate-400">
            © {{ date('Y') }} FDTNexa. Engineering Software.
        </p>
    </div>

</x-guest-layout>
