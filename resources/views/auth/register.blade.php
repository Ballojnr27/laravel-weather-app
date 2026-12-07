<x-page-layout variant="sunrise" mainClass="flex flex-1 flex-col" title="Register — {{ config('app.name', 'Weather App') }}">
    <x-slot:header>
        @include('partials.auth-header')
    </x-slot:header>

    <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-4 pb-12 pt-2 sm:px-6">
        <div class="glass-strong auth-card reveal is-visible mx-auto">
            <div class="text-center">
                <span class="section-eyebrow">Fresh start</span>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight">Create your account</h1>
                <p class="mt-2 text-sm text-blue-100/70">Free, private, and ready in under a minute.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                @csrf

                <div>
                    <label for="name" class="form-label">Name</label>
                    <input id="name" type="text"
                        class="form-input @error('name') is-invalid @enderror"
                        name="name" value="{{ old('name') }}" required autofocus autocomplete="name">

                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" type="email"
                        class="form-input @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required autocomplete="email">

                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password"
                        class="form-input @error('password') is-invalid @enderror"
                        name="password" required autocomplete="new-password">

                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password-confirm" class="form-label">Confirm password</label>
                    <input id="password-confirm" type="password" class="form-input"
                        name="password_confirmation" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn--primary !mt-6 w-full">
                    {{ __('Register') }}
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>

            <p class="mt-6 border-t border-white/10 pt-5 text-center text-sm text-blue-100/65">
                Already have an account?
                <a href="{{ route('login') }}" class="text-link">Login</a>
            </p>
        </div>
    </div>
</x-page-layout>
