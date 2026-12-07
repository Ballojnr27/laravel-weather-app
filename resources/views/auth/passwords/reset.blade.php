<x-page-layout variant="dawn" mainClass="flex flex-1 flex-col" title="Reset Password — {{ config('app.name', 'Weather App') }}">
    <x-slot:header>
        @include('partials.auth-header')
    </x-slot:header>

    <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-4 pb-12 pt-2 sm:px-6">
        <div class="glass-strong auth-card reveal is-visible mx-auto">
            <div class="text-center">
                <span class="section-eyebrow">Almost there</span>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight">Set a new password</h1>
                <p class="mt-2 text-sm leading-relaxed text-blue-100/70">
                    Choose a new password for <strong class="text-white">{{ $email ?? old('email') }}</strong>.
                </p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="mt-7 space-y-4">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" type="email"
                        class="form-input @error('email') is-invalid @enderror"
                        name="email" value="{{ $email ?? old('email') }}" required autocomplete="email">

                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password" class="form-label">New password</label>
                    <input id="password" type="password"
                        class="form-input @error('password') is-invalid @enderror"
                        name="password" required autocomplete="new-password" autofocus>

                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password-confirm" class="form-label">Confirm new password</label>
                    <input id="password-confirm" type="password" class="form-input"
                        name="password_confirmation" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn--primary !mt-6 w-full">
                    {{ __('Reset password') }}
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>

            <p class="mt-6 border-t border-white/10 pt-5 text-center text-sm text-blue-100/65">
                <a href="{{ route('login') }}" class="text-link">Back to login</a>
            </p>
        </div>
    </div>
</x-page-layout>
