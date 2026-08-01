<x-guest-layout>
    <div class="auth-title">{{ __('Create an account') }}</div>
    <div class="auth-subtitle">{{ __('Register to see pricing matched to your procurement tier.') }}</div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-field">
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="auth-field">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="auth-field">
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" type="text" name="phone" :value="old('phone')" required />
            <x-input-error :messages="$errors->get('phone')" />
        </div>

        <div class="auth-field">
            <x-input-label for="role" :value="__('Account Type')" />
            <select id="role" name="role" class="form-select">
                <option value="personal" {{ old('role') == 'personal' ? 'selected' : '' }}>Personal User</option>
                <option value="retailer" {{ old('role') == 'retailer' ? 'selected' : '' }}>Retailer</option>
                <option value="hospital" {{ old('role') == 'hospital' ? 'selected' : '' }}>Hospital</option>
            </select>
            <x-input-error :messages="$errors->get('role')" />
        </div>

        <div class="auth-field" id="organization_field">
            <x-input-label for="organization" :value="__('Organization Name')" />
            <x-text-input id="organization" type="text" name="organization" :value="old('organization')" />
            <x-input-error :messages="$errors->get('organization')" />
        </div>

        <div class="auth-field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="auth-field">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="auth-actions">
            <a class="link-muted" href="{{ route('login') }}">{{ __('Already registered?') }}</a>
            <x-primary-button>{{ __('Register') }}</x-primary-button>
        </div>
    </form>

    <script>
        // Organisation only applies to retailer/hospital accounts.
        (function () {
            var role = document.getElementById('role');
            var orgField = document.getElementById('organization_field');

            function toggleOrg() {
                orgField.style.display = role.value === 'personal' ? 'none' : 'block';
            }

            role.addEventListener('change', toggleOrg);
            toggleOrg();
        })();
    </script>
</x-guest-layout>
