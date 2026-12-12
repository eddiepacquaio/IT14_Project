@props(['storeName' => 'My Store'])

@php
    $storeName = $storeName ?: 'My Store';
@endphp

<aside class="sidebar tracktally-sidebar" id="sidebar">
    <div class="brand">
        <img src="{{ asset('icon.png') }}" alt="Track&amp;Tally Logo">
        <div class="brand-name">Track<span>&amp;</span>Tally</div>
    </div>

    <div class="menu-label">MAIN MENU</div>

    <nav class="nav-menu" aria-label="Main navigation">
        <a href="{{ route('dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('dashboard')])>
            <i class="fa-solid fa-house" aria-hidden="true"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('debtors.index') }}" @class(['nav-link', 'active' => request()->routeIs('debtors.*')])>
            <i class="fa-solid fa-users" aria-hidden="true"></i>
            <span>Debtors</span>
        </a>
        <a href="{{ route('sell.index') }}" @class(['nav-link', 'active' => request()->routeIs('sell.*')])>
            <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
            <span>Sell</span>
        </a>
        <a href="{{ route('inventory.index') }}" @class(['nav-link', 'active' => request()->routeIs('inventory.*')])>
            <i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
            <span>Inventory</span>
        </a>
        <a href="{{ route('reports.index') }}" @class(['nav-link', 'active' => request()->routeIs('reports.*')])>
            <i class="fa-solid fa-chart-column" aria-hidden="true"></i>
            <span>Reports</span>
        </a>
    </nav>

    <div class="sidebar-bottom store-owner-sidebar-bottom">
        @include('components.store-owner-profile', ['storeName' => $storeName])

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                <span>Log Out</span>
            </button>
        </form>
    </div>
</aside>
