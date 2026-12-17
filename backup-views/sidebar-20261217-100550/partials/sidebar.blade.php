@php
    $sbName  = $ownerName ?? ($displayName ?? null);
    $sbStore = $storeName ?? ($displayStore ?? null);
    if (!$sbName || !$sbStore) {
        try { $sbUser = auth()->user(); } catch (\Throwable $e) { $sbUser = null; }
        $sbName  = $sbName  ?: ($sbUser->name ?? session('owner_name') ?? 'Store Owner');
        $sbStore = $sbStore ?: ($sbUser->store_name ?? session('store_name') ?? 'My Store');
    }
    $sbItems = [
        ['url' => '/dashboard', 'label' => 'Home',      'icon' => 'fa-house',          'match' => ['dashboard', 'dashboard/*']],
        ['url' => '/debtors',   'label' => 'Debtors',   'icon' => 'fa-users',          'match' => ['debtors', 'debtors/*']],
        ['url' => '/sell',      'label' => 'Sell',      'icon' => 'fa-cart-shopping',  'match' => ['sell', 'sell/*']],
        ['url' => '/inventory', 'label' => 'Inventory', 'icon' => 'fa-boxes-stacked',  'match' => ['inventory', 'inventory/*']],
        ['url' => '/reports',   'label' => 'Reports',   'icon' => 'fa-chart-column',   'match' => ['reports', 'reports/*']],
    ];
@endphp

<aside class="sidebar">

    <div class="brand">
        <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo">
        <div class="brand-name">Track<span>&</span>Tally</div>
    </div>

    <div class="nav-label">MAIN MENU</div>

    <nav class="nav-links">
        @foreach($sbItems as $item)
            <a href="{{ url($item['url']) }}" class="{{ request()->is(...$item['match']) ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid {{ $item['icon'] }}"></i></span>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="sidebar-bottom">
        <div class="user-info">
            <div class="avatar">{{ strtoupper(substr($sbName, 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ $sbName }}</div>
                <div class="user-role">{{ $sbStore }}</div>
            </div>
        </div>

        <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button type="submit" class="logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                &nbsp; Log Out
            </button>
        </form>
    </div>

</aside>
<button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Show or hide menu" aria-expanded="true">
    <i class="fa-solid fa-bars"></i>
</button>

<script>
(function () {
    var body = document.body;
    var btn  = document.getElementById('sidebarToggle');
    var key  = 'tt_sidebar_collapsed';
    function apply(collapsed) {
        body.classList.toggle('sb-collapsed', collapsed);
        btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        try { localStorage.setItem(key, collapsed ? '1' : '0'); } catch (e) {}
    }
    var saved = null;
    try { saved = localStorage.getItem(key); } catch (e) {}
    if (saved === '1') { body.classList.add('sb-collapsed'); btn.setAttribute('aria-expanded', 'false'); }
    btn.addEventListener('click', function () { apply(!body.classList.contains('sb-collapsed')); });
})();
</script>