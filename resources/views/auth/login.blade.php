<x-guest-layout>
    <div class="auth-form">
        <div class="auth-form__intro">
            <p class="auth-form__eyebrow">Sign In</p>
            <h2 class="auth-form__title">Welcome back</h2>
            <p class="auth-form__description">
            Continue to the CLT dashboard to manage suppliers, nested layups, layers, and import/export workflows.
            </p>
        </div>

        <x-auth-session-status class="auth-session-status" :status="session('status')" />

        <div class="auth-demo-card">
            <p class="auth-demo-card__label">Demo account</p>
            <div class="auth-demo-card__grid">
                <div>
                    <p class="auth-demo-card__title">Email</p>
                <p>admin@example.com</p>
                </div>
                <div>
                    <p class="auth-demo-card__title">Password</p>
                <p>password</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="auth-form__form">
            @csrf

            <div class="auth-form__group">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="mt-2" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Enter your email address" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="auth-form__group">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-2"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="Enter your password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="auth-form__options">
                <label for="remember_me" class="auth-form__remember">
                    <input
                        id="remember_me"
                        type="checkbox"
                        class="auth-form__checkbox"
                        name="remember"
                    >
                    <span>{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="auth-form__link" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <div class="auth-form__actions">
                <p class="auth-form__hint">
                    Use your dashboard account to continue.
                </p>

                <x-primary-button class="w-full justify-center sm:min-w-[9rem]">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
