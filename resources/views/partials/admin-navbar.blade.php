
<aside class="admin-sidebar">

    <div class="admin-sidebar-logo">
        <a href="{{ route('admin.dashboard') }}">JANO EYEWEAR</a>
        <span>ADMINISTRATION</span>
    </div>

    <div class="admin-sidebar-menu">

        <p class="admin-menu-label">MAIN MENU</p>

        <a href="{{ route('admin.dashboard') }}" class="admin-menu-link">
            <span>01</span>
            Dashboard
        </a>

        <a href="{{ route('admin.categories.index') }}" class="admin-menu-link">
            <span>02</span>
            Categories
        </a>

        <a href="{{ route('admin.product.index') }}" class="admin-menu-link">
            <span>03</span>
            Products
        </a>

        <a href="{{ route('admin.brands.index') }}" class="admin-menu-link">
            <span>04</span>
            Brands
        </a>

        <p class="admin-menu-label admin-menu-second-label">CUSTOMER SERVICE</p>

        <a href="{{ route('admin.messages.index') }}" class="admin-menu-link">
            <span>05</span>
            Messages
        </a>
        <a href="{{ route('admin.orders.index') }}" class="admin-menu-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
    <span>06</span> Orders
</a>

    </div>

    <div class="admin-sidebar-bottom">

        <div class="admin-sidebar-user">
            <span class="admin-user-label">CONNECTED AS</span>
            <strong>{{ auth()->user()->name }}</strong>
            <small>Administrator</small>
        </div>

        <a href="{{ route('home') }}" class="admin-back-store">
            ← Back to Store
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="admin-logout-button">
                Logout
            </button>
        </form>

    </div>

</aside>
