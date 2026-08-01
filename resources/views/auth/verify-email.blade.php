<x-guest-layout>
    <div class="auth-title">{{ __('Verify your email') }}</div>
    <div class="auth-subtitle">
        {{ __('Thanks for signing up. Please click the link we just emailed you to verify your address. If it did not arrive, we can send another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="form-status auth-field">
            {{ __('A new verification link has been sent to your email address.') }}
        </div>
    @endif

    <div class="auth-actions">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link-muted">{{ __('Log out') }}</button>
        </form>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>{{ __('Resend email') }}</x-primary-button>
        </form>
    </div>
</x-guest-layout>
