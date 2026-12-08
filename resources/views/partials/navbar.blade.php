
<header class="navbar">

    <!-- LOGO -->
    <a href="{{ route('home') }}" class="logo">
        JANO<span> EYEWEAR</span>
    </a>

    <!-- NAVIGATION -->
    <nav class="nav-links">

        <a href="{{ route('home') }}">Home</a>

        <div class="nav-dropdown">

            <a href="#" class="nav-dropdown-link">
                Shop
            </a>

            <div class="nav-dropdown-menu">
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category->id) }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

        </div>

        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact</a>

    </nav>

    <!-- ACTIONS -->
    <div class="nav-actions">

        <!-- SEARCH -->
        <form action="{{ route('products.search') }}" method="GET" class="nav-search-form">

            <input
                type="text"
                name="search"
                placeholder="Search products..."
                aria-label="Search products"
                required
            >

            <button type="submit" class="nav-icon-link" aria-label="Search">

                <svg viewBox="0 0 24 24" width="20" height="20"
                     fill="none" stroke="currentColor"
                     stroke-width="1.5" stroke-linecap="round">
                    <circle cx="10.8" cy="10.8" r="6.8"/>
                    <path d="m16 16 4.5 4.5"/>
                </svg>

            </button>

        </form>

        <!-- ACCOUNT -->
        @if (auth()->check())

            @if (auth()->user()->role === 'admin')

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-icon-link"
                   aria-label="Admin Dashboard"
                   title="Admin Dashboard">

            @else

                <a href="{{ route('account') }}"
                   class="nav-icon-link"
                   aria-label="My Account"
                   title="My Account">

            @endif

                <svg viewBox="0 0 24 24" width="20" height="20"
                     fill="none" stroke="currentColor"
                     stroke-width="1.5" stroke-linecap="round">
                    <circle cx="12" cy="8" r="3.5"/>
                    <path d="M5 20c.5-3.5 3.2-5.5 7-5.5s6.5 2 7 5.5"/>
                </svg>

            </a>

        @else

            <a href="{{ route('login') }}"
               class="nav-icon-link"
               aria-label="Account"
               title="Account">

                <svg viewBox="0 0 24 24" width="20" height="20"
                     fill="none" stroke="currentColor"
                     stroke-width="1.5" stroke-linecap="round">
                    <circle cx="12" cy="8" r="3.5"/>
                    <path d="M5 20c.5-3.5 3.2-5.5 7-5.5s6.5 2 7 5.5"/>
                </svg>

            </a>

        @endif

        <!-- CART -->
        <a href="{{ route('cart.index') }}"
           class="nav-icon-link"
           aria-label="Shopping Bag"
           title="Shopping Bag">

            <svg viewBox="0 0 24 24" width="20" height="20"
                 fill="none" stroke="currentColor"
                 stroke-width="1.5" stroke-linecap="round"
                 stroke-linejoin="round">
                <path d="M5 8h14l1 12H4L5 8Z"/>
                <path d="M9 8a3 3 0 0 1 6 0"/>
            </svg>

        </a>

        <!-- LOGOUT -->
        @if (auth()->check())

            <form action="{{ route('logout') }}" method="POST"
                  class="nav-logout-form">

                @csrf

                <button type="submit" class="nav-logout-button">
                    Logout
                </button>

            </form>

        @endif

    </div>

</header>
