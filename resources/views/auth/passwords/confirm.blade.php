<x-page-layout variant="night" mainClass="flex flex-1 flex-col" title="Confirm Password — {{ config('app.name', 'Weather App') }}">
    <x-slot:header>
        @include('partials.app-header')
    </x-slot:header>

    <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-4 pb-12 pt-2 sm:px-6">
        <div class="glass-strong auth-card reveal is-visible mx-auto">
            <div class="text-center">
                <span class="section-eyebrow">Security check</span>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight">{{ __('Confirm your password') }}</h1>
                <p class="mt-2 text-sm leading-relaxed text-blue-100/70">
                    {{ __('Please confirm your password before continuing.') }}
                </p>
            </div>

            <form method="POST" action="{{ route('password.confirm') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password"
                        class="form-input @error('password') is-invalid @enderror"
                        name="password" required autocomplete="current-password" autofocus>

                    @error('password')
                        <span class="form-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn--primary w-full">
                    {{ __('Confirm password') }}
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m5 13 4 4L19 7" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>

            @if (Route::has('password.request'))
                <p class="mt-6 border-t border-white/10 pt-5 text-center text-sm text-blue-100/65">
                    <a class="text-link" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                </p>
            @endif
        </div>
    </div>
</x-page-layout>
