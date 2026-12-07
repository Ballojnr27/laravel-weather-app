<x-page-layout variant="night" mainClass="flex flex-1 flex-col" title="Forgot Password — {{ config('app.name', 'Weather App') }}">
    <x-slot:header>
        @include('partials.auth-header')
    </x-slot:header>

    <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-4 pb-12 pt-2 sm:px-6">
        <div class="glass-strong auth-card reveal is-visible mx-auto">
            <div class="text-center">
                <span class="section-eyebrow">Password help</span>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight">Forgot your password?</h1>
                <p class="mt-2 text-sm leading-relaxed text-blue-100/70">
                    Enter your registered email address and we will send you a secure recovery link.
                </p>
            </div>

            @if (session('status'))
                <div class="form-alert form-alert--success mt-6" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">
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

                <button type="submit" class="btn btn--primary w-full">
                    {{ __('Send recovery link') }}
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>

            <p class="mt-6 border-t border-white/10 pt-5 text-center text-sm text-blue-100/65">
                Remembered it?
                <a href="{{ route('login') }}" class="text-link">Back to login</a>
            </p>
        </div>
    </div>
</x-page-layout>
