<a href="{{ url('/') }}" class="flex items-center gap-3">
    <span class="brand-mark">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="9" cy="9" r="3.2" fill="#fde68a" />
            <path d="M6.5 18a3.5 3.5 0 0 1-.2-7 5 5 0 0 1 9.6-.8A3.9 3.9 0 0 1 18 18H6.5Z"
                fill="#fff" />
        </svg>
    </span>
    <span class="text-lg font-extrabold tracking-tight">{{ config('app.name', 'Weather App') }}</span>
</a>
