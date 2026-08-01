<x-guest-layout>
    <div class="auth-title">{{ __('Reset password') }}</div>
    <div class="auth-subtitle">
        {{ __('Enter your email address and we will send you a link to choose a new password.') }}
    </div>

    <x-auth-session-status class="auth-field" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="auth-field">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="auth-actions">
            <a class="link-muted" href="{{ route('login') }}">{{ __('Back to sign in') }}</a>
            <x-primary-button>{{ __('Email reset link') }}</x-primary-button>
        </div>
    </form>
</x-guest-layout>
