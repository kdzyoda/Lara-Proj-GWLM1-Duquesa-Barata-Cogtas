
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Paddler's Coffee Hauz — a campus-inspired coffee shop concept for the Caraga State University community."
    >

    <title>@yield('title', "Paddler's Coffee Hauz")</title>

    <!-- Shared Website Stylesheet -->
    <link
        rel="stylesheet"
        href="{{ asset('css/layout.css') }}"
    >

    <!-- Page-Specific Stylesheets -->
    @stack('styles')
</head>

<body>

    <!-- ========================================
         SHARED NAVIGATION
    ========================================= -->
    <header class="site-header">
        <nav class="navbar" aria-label="Main navigation">

            <!-- Website Branding -->
            <a
                href="{{ route('home') }}"
                class="navbar-brand"
                aria-label="Paddler's Coffee Hauz Home"
            >
                <img
                    src="{{ asset('images/paddlerscoffeehauz.png') }}"
                    alt="Paddler's Coffee Hauz Logo"
                    class="navbar-logo"
                    width="52"
                    height="52"
                >

                <span>Paddler's Coffee Hauz</span>
            </a>

            <!-- Navigation Links -->
            <div class="nav-links">

                <a
                    href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'active' : '' }}"
                    @if(request()->routeIs('home')) aria-current="page" @endif
                >
                    Home
                </a>

                <a
                    href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'active' : '' }}"
                    @if(request()->routeIs('about')) aria-current="page" @endif
                >
                    About Us
                </a>

                <a
                    href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'active' : '' }}"
                    @if(request()->routeIs('contact')) aria-current="page" @endif
                >
                    Contact
                </a>

                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        @if(request()->routeIs('dashboard')) aria-current="page" @endif
                    >
                        Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="{{ request()->routeIs('login') ? 'active' : '' }}"
                        @if(request()->routeIs('login')) aria-current="page" @endif
                    >
                        Login
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="{{ request()->routeIs('register') ? 'active' : '' }}"
                        @if(request()->routeIs('register')) aria-current="page" @endif
                    >
                        Register
                    </a>
                @endauth

            </div>
        </nav>
    </header>

    <!-- ========================================
         INDIVIDUAL PAGE CONTENT
    ========================================= -->
    <main id="main-content">
        @if(session('success'))
            <div role="status" style="max-width: 1120px; margin: 1rem auto 0; padding: 0.85rem 1.25rem; border-radius: 10px; background: #ecfdf3; border: 1px solid #abefc6; color: #067647; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div role="alert" style="max-width: 1120px; margin: 1rem auto 0; padding: 0.85rem 1.25rem; border-radius: 10px; background: #fef3f2; border: 1px solid #fecdca; color: #b42318; font-weight: 600;">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- ========================================
         SHARED FOOTER
    ========================================= -->
    <footer class="site-footer">

        <p>
            &copy; {{ date('Y') }} Paddler's Coffee Hauz.
            All rights reserved.
        </p>

        <p>
            Laravel Group Project — IT 110 | GWLM1
        </p>

        <p>
            Developed by
            Khizha Duquesa (Member 1),
            Eleanore Barata (Member 2), and
            Demart Cogtas (Member 3).
        </p>

        <p>
            An independent student startup concept
            inspired by the Caraga State University community.
        </p>

    </footer>

    <!-- Page-Specific JavaScript -->
    @stack('scripts')

</body>
</html>
