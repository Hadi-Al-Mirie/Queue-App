<!doctype html>
<html lang="en" data-bs-theme="light">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="user-id" content="{{ auth()->id() }}">
        @vite(['resources/js/app.js'])
        <title>@yield('title', 'Queue App')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

        <style>
            :root {
                --sidebar-w: 260px;
                --header-h: 56px;
                --app-body-bg: var(--bs-body-bg, #ffffff);
                --app-border-color: var(--bs-border-color, #dee2e6);
                --sidebar-active-bg: #000000;
                --sidebar-active-color: #ffffff;
            }

            html,
            body {
                height: 100%;
            }

            body {
                min-height: 100vh;
            }

            /* SIDEBAR — fixed, full height */
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: var(--sidebar-w);
                flex: 0 0 var(--sidebar-w);
                overflow-y: auto;
                background: var(--app-body-bg) !important;
                border-right: 1px solid var(--app-border-color);
                z-index: 1030;
            }

            /* Brand block with full-width logo + title below */
            .sidebar-brand {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                background: var(--app-body-bg) !important;
                text-align: center;
                padding: 0;
                margin: 0;
                margin-bottom: 15px !important;
                margin-top: 15px !important;
            }

            .sidebar-logo {
                width: 100%;
                height: auto;
                display: block;
                max-height: 80px;
                object-fit: contain;
            }

            .sidebar-title {
                display: block;
                width: 100%;
                padding: .5rem .75rem;
                /* spacing under image */
                font-weight: 700;
                font-size: 1.4rem;
                color: #000000;
            }

            /* MAIN — takes remaining width */
            .main-content,
            .content-with-sidebar {
                margin-left: var(--sidebar-w);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                flex: 1 1 auto;
            }

            /* (optional) sticky header INSIDE main */
            .main-header {
                position: sticky;
                top: 0;
                z-index: 1020;
                background: var(--app-body-bg);
                border-bottom: 1px solid var(--app-border-color);
            }

            /* active nav */
            .sidebar .nav-link.active {
                background: var(--sidebar-active-bg);
                color: var(--sidebar-active-color);
                font-weight: 600;
            }

            .brand {
                letter-spacing: .4px;
            }

            /* MOBILE */
            @media (max-width: 991.98px) {
                .sidebar {
                    transform: translateX(-100%);
                    transition: transform .2s ease;
                }

                .sidebar.show {
                    transform: translateX(0);
                }

                .main-content,
                .content-with-sidebar {
                    margin-left: 0;
                }

                .sidebar-backdrop {
                    display: none;
                    position: fixed;
                    inset: 0;
                    background: rgba(0, 0, 0, .35);
                    z-index: 1029;
                }

                .sidebar-backdrop.show {
                    display: block;
                }
            }
        </style>


        @stack('styles')
    </head>

    <body>
        {{-- fixed, full-height sidebar --}}
        @include('layouts.partials.sidebar')

        {{-- main area (takes remaining width) --}}
        <main class="main-content">
            @include('layouts.partials.header') {{-- header now only as wide as main --}}
            <div class="container-fluid py-4">
                @include('layouts.partials.flash')
                @include('layouts.partials.toasts')
                @yield('content')
            </div>
        </main>

        <div id="sidebarBackdrop" class="sidebar-backdrop d-lg-none"></div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggle');

            function toggleSidebar() {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            }
            toggleBtn?.addEventListener('click', toggleSidebar);
            backdrop?.addEventListener('click', toggleSidebar);
        </script>
        @stack('scripts')
    </body>


</html>
