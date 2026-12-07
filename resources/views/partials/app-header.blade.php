<header class="site-header is-scrolled">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
        @include('partials.brand')

        <nav class="flex items-center gap-2 sm:gap-3" aria-label="Account">
            <a href="{{ route('home') }}" class="nav-link hidden px-2 sm:inline">Dashboard</a>
            <a href="{{ route('history') }}" class="nav-link hidden px-2 sm:inline">Search history</a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn btn--ghost !px-4 !py-2 text-sm">
                    Log out
                </button>
            </form>
        </nav>
    </div>
</header>
