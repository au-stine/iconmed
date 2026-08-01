<x-guest-layout>
    <div class="auth-title">{{ __('Sign in') }}</div>
    <div class="auth-subtitle">{{ __('Access your IconMed procurement account.') }}</div>

    <x-auth-session-status class="auth-field" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="auth-field">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="auth-field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="form-check">
            <input id="remember_me" type="checkbox" name="remember">
            <span>{{ __('Remember me') }}</span>
        </label>

        <div class="auth-actions">
            @if (Route::has('password.request'))
                <a class="link-muted" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @else
                <span></span>
            @endif

            <x-primary-button>{{ __('Log in') }}</x-primary-button>
        </div>
    </form>

    <div class="auth-actions" style="justify-content:center;margin-top:20px;">
        <a class="link-muted" href="{{ route('register') }}">{{ __('Need an account? Register') }}</a>
    </div>
</x-guest-layout>
