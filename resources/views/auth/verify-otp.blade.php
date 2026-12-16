<x-guest-layout>

    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-800">
            Two-Factor Authentication
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            We have sent a six-digit verification code to your registered email address.
        </p>

        <p class="mt-2 text-sm font-semibold text-indigo-600">
            The code expires after 5 minutes.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login.otp.verify') }}">
        @csrf

        <div>
            <x-input-label for="code" value="Verification Code" />

            <x-text-input
                id="code"
                class="block mt-1 w-full text-center text-2xl tracking-widest"
                type="text"
                name="code"
                required
                autofocus
                inputmode="numeric"
                autocomplete="one-time-code"
                maxlength="6"
                pattern="[0-9]{6}"
                placeholder="000000"
            />

            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                Verify and Sign In
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 border-t pt-4 text-center">
        <p class="mb-3 text-sm text-gray-600">
            Didn't receive your code?
        </p>

        <form method="POST" action="{{ route('login.otp.resend') }}">
            @csrf

            <x-secondary-button>
                Resend Verification Code
            </x-secondary-button>
        </form>
    </div>

</x-guest-layout>