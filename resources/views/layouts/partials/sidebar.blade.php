<aside class="sidebar bg-body-tertiary">
    {{-- Brand (same height as header) --}}
    <a href="{{ route('dashboard') }}" class="sidebar-brand text-decoration-none">
        <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }} logo" class="sidebar-logo">
        <span class="sidebar-title">{{ config('app.name', 'Queue App') }}</span>
    </a>

    {{-- Navigation --}}
    <nav class="mt-2">
        <ul class="nav nav-pills flex-column gap-1 px-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}"
                    href="{{ route('posts.index') }}">
                    <i class="bi bi-card-text me-2"></i> Posts
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('conversations.index') }}"
                    class="nav-link d-flex align-items-center {{ request()->routeIs('conversations.*') ? 'active' : '' }}"
                    aria-current="{{ request()->routeIs('conversations.*') ? 'page' : 'false' }}">
                    <i class="bi bi-chat-dots me-2" aria-hidden="true"></i> {{-- or any icon system you use --}}
                    <span>Messenger</span>
                    @isset($messengerUnreadTotal)
                        @if ($messengerUnreadTotal > 0)
                            <span class="badge rounded-pill text-bg-primary ms-auto">{{ $messengerUnreadTotal }}</span>
                        @endif
                    @endisset
                </a>
            </li>

            {{-- Uncomment when posts/profile are ready
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}"
           href="{{ route('posts.index') }}">
          <i class="bi bi-card-text me-2"></i> Posts
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('profile.show') ? 'active' : '' }}"
           href="{{ route('profile.show') }}">
          <i class="bi bi-person-circle me-2"></i> Profile
        </a>
      </li>
      --}}
        </ul>
    </nav>
</aside>
