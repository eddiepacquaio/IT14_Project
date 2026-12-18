{{-- resources/views/partials/sidebar.blade.php --}}
{{-- Collapsible sidebar: same navy + gold theme, curved active tab, hamburger toggle (3 equal lines) --}}

@php
    // Always read the logged-in Store Owner from the database, so profile edits show immediately.
    $sbUserId  = auth()->id() ?? session('user_id');
    $sbUser    = $sbUserId ? \Illuminate\Support\Facades\DB::table('users')->where('id', $sbUserId)->first() : null;
    $sbName    = trim((string) ($sbUser->owner_name ?? '')) ?: trim((string) ($sbUser->name ?? '')) ?: trim((string) ($sbUser->store_name ?? ''));
    $sbInitial = strtoupper(mb_substr($sbName !== '' ? $sbName : 'S', 0, 1));

    // Adjust the URLs if your routes are different
    $sbMenu = [
        ['label' => 'Home',      'icon' => 'fa-house',         'url' => '/dashboard', 'match' => ['dashboard', 'dashboard/*', 'home']],
        ['label' => 'Debtors',   'icon' => 'fa-users',         'url' => '/debtors',   'match' => ['debtors', 'debtors/*']],
        ['label' => 'Sell',      'icon' => 'fa-cart-shopping', 'url' => '/sell',      'match' => ['sell', 'sell/*']],
        ['label' => 'Inventory', 'icon' => 'fa-boxes-stacked', 'url' => '/inventory', 'match' => ['inventory', 'inventory/*']],
        ['label' => 'Reports',   'icon' => 'fa-chart-simple',  'url' => '/reports',   'match' => ['reports', 'reports/*']],
    ];
@endphp

{{-- Apply saved state BEFORE the sidebar renders (no flicker) --}}
<script>
(function () {
    try {
        var saved = localStorage.getItem('sbCollapsed');
        var collapsed = saved === null ? window.innerWidth <= 1100 : saved === '1';
        if (collapsed) document.documentElement.classList.add('sb-collapsed');
    } catch (e) {}
})();
</script>

<style>
    :root { --sb-w: 245px; --sb-gold: #D9A928; --sb-navy: #172B4D; --sb-active: #3B4B69; --sb-btn: #3B5998; --sb-btn-hover: #4A6BB0; }
    :where(:root) { --navy: #172B4D; --navy-light: #243D63; --gold: #D9A928; --cream: #F7F5EF; --white: #FFFFFF; --text: #27364B; --muted: #8993A3; --border: #E8E9EC; --green: #218653; --red: #D94B45; --shadow: 0 5px 20px rgba(23,43,77,.055); }
    html.sb-collapsed { --sb-w: 82px; }

    #sidebar, #sidebar * { box-sizing: border-box; }

    #sidebar {
        position: fixed;
        left: 0; top: 0;
        width: var(--sb-w);
        height: 100vh; height: 100dvh;
        display: flex;
        flex-direction: column;
        padding: 26px 0 22px 14px;
        background:
            radial-gradient(circle at top right, rgba(217,169,40,.13), transparent 35%),
            linear-gradient(160deg, #1C3459 0%, #172B4D 55%, #10213D 100%);
        border-right: 4px solid var(--sb-active);
        box-shadow: 5px 0 25px rgba(23,43,77,.12);
        z-index: 1000;
        overflow: hidden;
        transition: width .3s ease, transform .3s ease;
        font-family: 'Inter', Arial, sans-serif;
    }

    /* BRAND */
    #sidebar .brand {
        display: flex; align-items: center; gap: 12px;
        padding: 0 18px 24px 8px;
        color: #fff; flex-shrink: 0;
    }
    #sidebar .brand img {
        width: 43px; height: 43px; object-fit: contain;
        background: #fff; border-radius: 12px; padding: 4px;
        flex-shrink: 0; box-shadow: 0 4px 12px rgba(0,0,0,.12);
    }
    #sidebar .brand-name {
        font-size: 18px; font-weight: 900; letter-spacing: -.5px; white-space: nowrap;
    }
    #sidebar .brand-name span { color: var(--sb-gold); }

    #sidebar .nav-label {
        color: #91A0B7; font-size: 10px; font-weight: 800;
        letter-spacing: 1.5px; padding: 0 12px; margin-bottom: 4px;
        white-space: nowrap;
    }

    /* NAV */
    #sidebar .nav-links {
        display: flex; flex-direction: column; gap: 6px;
        padding: 22px 0;                 /* room for the curved corners */
        overflow-y: auto; overflow-x: hidden;
        scrollbar-width: none;
    }
    #sidebar .nav-links::-webkit-scrollbar { display: none; }

    #sidebar .nav-links a,
    #sidebar .nav-links button.nav-btn {
        position: relative;
        display: flex; align-items: center; gap: 14px;
        width: 100%; height: 50px; padding: 0 16px;
        border: 0; background: transparent; cursor: pointer;
        color: #D6DDE8; text-decoration: none;
        font-family: inherit; font-size: 13px; font-weight: 600;
        white-space: nowrap; text-align: left;
        border-radius: 14px 0 0 14px;     /* flat on the right so it joins the gold line */
        transition: background .2s, color .2s;
    }
    #sidebar .nav-links a:hover,
    #sidebar .nav-links button.nav-btn:hover {
        background: rgba(255,255,255,.1); color: #fff;
    }
    #sidebar .nav-icon {
        width: 22px; min-width: 22px; text-align: center; font-size: 17px;
    }

    /* ACTIVE TAB (gold, with curved corners flowing into the right line) */
    #sidebar .nav-links a.active {
        background: var(--sb-active); color: #fff; font-weight: 800;
        box-shadow: inset 3px 0 0 var(--sb-gold);
    }
    #sidebar .nav-links a.active::before,
    #sidebar .nav-links a.active::after {
        content: ""; position: absolute; right: 0;
        width: 20px; height: 20px; pointer-events: none;
    }
    #sidebar .nav-links a.active::before {
        top: -20px;
        background: radial-gradient(circle at 0 0, transparent 19px, var(--sb-active) 20px);
    }
    #sidebar .nav-links a.active::after {
        bottom: -20px;
        background: radial-gradient(circle at 0 100%, transparent 19px, var(--sb-active) 20px);
    }

    /* BOTTOM */
    #sidebar .sidebar-bottom {
        margin-top: auto;
        border-top: 1px solid rgba(255,255,255,.13);
        padding: 16px 0 0;
    }
    #sidebar .user-info {
        display: flex; align-items: center; gap: 10px;
        margin: 0 18px 12px 0; padding: 10px; min-width: 0;
        background: rgba(255,255,255,.06); border-radius: 12px;
    }
    #sidebar .avatar {
        width: 37px; height: 37px; border-radius: 12px;
        background: var(--sb-gold); color: var(--sb-navy);
        display: grid; place-items: center; font-weight: 900; flex-shrink: 0;
    }
    #sidebar .user-name {
        color: #fff; font-size: 12px; font-weight: 700;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    #sidebar .user-role { color: #AAB6C8; font-size: 10px; margin-top: 3px; }
    #sidebar .logout-form { margin: 0; }
    #sidebar .logout-form .nav-btn:hover { background: rgba(217,169,40,.18); color: #FFE6A0; }

    /* HAMBURGER TOGGLE (3 equal lines) */
    #sidebar .sb-toggle {
        width: 42px; height: 42px; border-radius: 50%;
        border: 1px solid rgba(255,255,255,.35); background: var(--sb-btn); cursor: pointer;
        display: grid; place-items: center;
        margin: 14px 18px 0 auto;
        transition: background .2s, transform .2s;
    }
    #sidebar .sb-toggle:hover { background: var(--sb-btn-hover); transform: scale(1.06); }
    .hamburger { display: flex; flex-direction: column; gap: 4px; width: 18px; }
    .hamburger span {
        display: block; width: 100%; height: 2px;
        background: #fff; border-radius: 2px; transition: background .2s;
    }
    
    /* Mobile hamburger + backdrop */
    .sb-mobile-toggle {
        display: none; position: fixed; top: 14px; left: 14px; z-index: 900;
        width: 44px; height: 44px; border: 0; border-radius: 13px;
        background: var(--sb-btn); border: 1px solid rgba(255,255,255,.35); cursor: pointer;
        place-items: center; box-shadow: 0 5px 18px rgba(23,43,77,.25);
    }
    .sb-backdrop {
        display: none; position: fixed; inset: 0; z-index: 999;
        background: rgba(16,33,61,.5);
    }
    .sb-backdrop.show { display: block; }

    /* DESKTOP / TABLET: content follows the sidebar width on every page */
    @media (min-width: 761px) {
        .main {
            margin-left: var(--sb-w) !important;
            width: calc(100% - var(--sb-w)) !important;
            transition: margin .3s ease, width .3s ease;
        }

        /* COLLAPSED (icons only) */
        html.sb-collapsed #sidebar .brand { justify-content: center; padding: 0 0 24px; }
        html.sb-collapsed #sidebar .brand-name,
        html.sb-collapsed #sidebar .nav-label,
        html.sb-collapsed #sidebar .label,
        html.sb-collapsed #sidebar .user-text { display: none; }
        html.sb-collapsed #sidebar .nav-links a,
        html.sb-collapsed #sidebar .nav-links button.nav-btn { justify-content: center; padding: 0; }
        html.sb-collapsed #sidebar .user-info { justify-content: center; margin: 0 0 12px; padding: 0; background: transparent; }
        html.sb-collapsed #sidebar .sb-toggle { margin: 14px auto 0; }
    }

    /* PHONE: off-canvas drawer */
    @media (max-width: 760px) {
        #sidebar { width: 260px; transform: translateX(-100%); }
        #sidebar.open { transform: translateX(0); }
        .sb-mobile-toggle { display: grid; }
        .mobile-menu-button { display: none !important; }   /* old per-page hamburger; the shared one replaces it */
        .sb-mobile-toggle .hamburger span { background: #fff; }
        .main { margin-left: 0 !important; width: 100% !important; padding-top: 72px !important; }
    }
</style>

<button type="button" class="sb-mobile-toggle" id="sbMobileToggle" aria-label="Open menu">
    <span class="hamburger"><span></span><span></span><span></span></span>
</button>
<div class="sb-backdrop" id="sbBackdrop"></div>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        <img src="{{ asset('icon.png') }}" alt="Track&Tally">
        <div class="brand-name">Track<span>&amp;</span>Tally</div>
    </div>

    <div class="nav-label">MAIN MENU</div>

    <nav class="nav-links">
        @foreach ($sbMenu as $item)
            <a href="{{ url($item['url']) }}"
               title="{{ $item['label'] }}"
               class="{{ request()->is(...$item['match']) ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid {{ $item['icon'] }}"></i></span>
                <span class="label">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="sidebar-bottom">

        <div class="user-info">
            <div class="avatar">{{ $sbInitial }}</div>
            <div class="user-text" style="min-width:0;">
                <div class="user-name">Store Owner</div>
                <div class="user-role">{{ $sbName }}</div>
            </div>
        </div>

        <form method="POST" action="{{ url('/logout') }}" class="logout-form">
            @csrf
            <div class="nav-links" style="padding:0;">
                <button type="submit" class="nav-btn" title="Log Out">
                    <span class="nav-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                    <span class="label">Log Out</span>
                </button>
            </div>
        </form>

        <button type="button" class="sb-toggle" id="sbToggle" aria-label="Toggle sidebar">
            <span class="hamburger"><span></span><span></span><span></span></span>
        </button>

    </div>
</aside>

<script>
(function () {
    var root = document.documentElement;
    var sb   = document.getElementById('sidebar');
    var bd   = document.getElementById('sbBackdrop');
    var mq   = window.matchMedia('(max-width: 760px)');

    function openMobile()  { sb.classList.add('open');    bd.classList.add('show'); }
    function closeMobile() { sb.classList.remove('open'); bd.classList.remove('show'); }

    document.getElementById('sbToggle').addEventListener('click', function () {
        if (mq.matches) { closeMobile(); return; }
        var collapsed = root.classList.toggle('sb-collapsed');
        try { localStorage.setItem('sbCollapsed', collapsed ? '1' : '0'); } catch (e) {}
    });

    document.getElementById('sbMobileToggle').addEventListener('click', openMobile);
    bd.addEventListener('click', closeMobile);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMobile(); });
    (mq.addEventListener ? mq.addEventListener('change', closeMobile) : mq.addListener(closeMobile));

    /* Keep page content beside the sidebar, even on pages that don't use .main */
    var target = null;
    function findTarget() {
        var m = document.querySelector('main');          // prefer the real <main> (avoids double offset on wrapper divs)
        if (m && m.offsetWidth > 300) return m;
        var kids = Array.prototype.slice.call(document.body.children);
        for (var i = 0; i < kids.length; i++) {
            var e = kids[i];
            if (e === sb || /^(SCRIPT|STYLE|LINK|BUTTON)$/.test(e.tagName)) continue;
            if (e.id === 'sbBackdrop' || e.classList.contains('sb-mobile-toggle')) continue;
            if (getComputedStyle(e).position === 'fixed') continue;
            if (e.offsetWidth > 300 && e.offsetHeight > 100) return e;
        }
        return null;
    }
    function fit() {
        if (!target) target = findTarget();
        if (!target || !sb.offsetWidth) return;
        var adj  = parseFloat(target.getAttribute('data-sb-adj')) || 0;
        var left = target.getBoundingClientRect().left - adj;   // where it sits without my adjustment
        var need = mq.matches ? 0 : Math.max(0, Math.round(sb.getBoundingClientRect().right - left));
        if (need === adj) return;
        var base = (parseFloat(getComputedStyle(target).marginLeft) || 0) - adj;
        var ml   = Math.max(0, base) + need;
        target.style.setProperty('margin-left', ml + 'px', 'important');
        target.style.setProperty('max-width', 'calc(100% - ' + ml + 'px)', 'important');
        target.setAttribute('data-sb-adj', need);
    }
    function safeFit() { if (document.readyState !== 'loading') fit(); }
    document.addEventListener('DOMContentLoaded', fit);
    window.addEventListener('load', fit);
    window.addEventListener('resize', fit);
    if (window.ResizeObserver) new ResizeObserver(safeFit).observe(sb);
})();
</script>