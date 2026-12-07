<x-page-layout variant="aurora" mainClass="flex flex-1 flex-col" title="Login — {{ config('app.name', 'Weather App') }}">
    <x-slot:header>
        @include('partials.auth-header')
    </x-slot:header>

    <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-4 pb-12 pt-4 sm:px-6">
        <div class="glass-strong auth-card reveal is-visible mx-auto">
            <div class="text-center">
                <span class="section-eyebrow">Welcome back</span>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight">Login to your account</h1>
                <p class="mt-2 text-sm text-blue-100/70">Pick up where you left off with your private forecasts.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" type="email"
                        class="form-input @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required autofocus autocomplete="email">

                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between gap-3">
                        <label for="password" class="form-label !mb-0">Password</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-sky-300 hover:text-sky-100">
                            Forgot password?
                        </a>
                    </div>
                    <input id="password" type="password"
                        class="form-input mt-2 @error('password') is-invalid @enderror"
                        name="password" required autocomplete="current-password">

                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn--primary w-full">
                    {{ __('Login') }}
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>

            <p class="mt-6 border-t border-white/10 pt-5 text-center text-sm text-blue-100/65">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-link">Register</a>
            </p>
        </div>
    </div>
</x-page-layout>
