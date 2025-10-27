<nav class="navbar navbar-expand-lg bg-body border-bottom sticky-top">
    <div class="container-fluid">
        <button id="sidebarToggle" class="btn btn-outline-secondary d-lg-none me-2" type="button"
            aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>
        <div class="ms-auto d-flex align-items-center gap-2">
            @auth
                <span class="text-secondary small d-none d-sm-inline">Hi,
                    {{ Auth::user()->full_name ?? Auth::user()->email }}</span>
                {{-- <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> New Post
                </a> --}}
                <form class="d-inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            @endauth

            @guest
                <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}"><i
                        class="bi bi-box-arrow-in-right"></i> Login</a>
                <a class="btn btn-primary btn-sm" href="{{ route('register') }}"><i class="bi bi-person-plus"></i>
                    Register</a>
            @endguest
        </div>
    </div>
</nav>
