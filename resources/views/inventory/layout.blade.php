<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventory') | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root{--navy:#172B4D;--navy-light:#29456F;--gold:#D9A928;--gold-light:#F0C75E;--gold-soft:#FBF5E5;--cream:#F5F3ED;--text:#27364B;--muted:#8993A3;--border:#E8E9EC;--green:#218653;--red:#D94B45;--orange:#DC8B28;--shadow:0 8px 30px rgba(23,43,77,.06)}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:Inter,sans-serif;background:var(--cream);color:var(--text);min-height:100vh}
        a{text-decoration:none;color:inherit}
        button,input,select,textarea{font-family:inherit}

        /* sidebar (same as other pages) */
        .sidebar{position:fixed;top:0;left:0;width:245px;height:100vh;padding:25px 14px;background:var(--navy);color:#fff;display:flex;flex-direction:column;z-index:1000;overflow-y:auto;transition:transform .3s ease}
        .brand{display:flex;align-items:center;gap:12px;padding:0 12px 34px}
        .brand img{width:43px;height:43px;object-fit:contain;border-radius:10px;background:#fff;padding:3px}
        .brand-name{font-size:19px;font-weight:900;letter-spacing:-.7px;color:#fff}
        .brand-name span{color:var(--gold-light)}
        .menu-label{color:#9AABC2;font-size:10px;font-weight:800;letter-spacing:1.5px;padding:0 14px;margin:8px 0 13px}
        .nav-menu{display:flex;flex-direction:column;gap:5px}
        .nav-link{display:flex;align-items:center;gap:14px;min-height:47px;padding:12px 14px;color:#D3DCE9;border-radius:11px;border-left:3px solid transparent;font-size:12px;font-weight:600;transition:.2s ease}
        .nav-link i{width:19px;text-align:center;font-size:14px}
        .nav-link:hover{background:rgba(255,255,255,.08);color:#fff}
        .nav-link.active{background:#344A69;border-left-color:var(--gold);color:#fff;font-weight:800}
        .nav-link.active i{color:var(--gold-light)}
        .sidebar-bottom{margin-top:auto}
        .sidebar-profile{display:flex;align-items:center;gap:11px;padding:23px 10px 17px;border-top:1px solid rgba(255,255,255,.1)}
        .avatar{width:38px;height:38px;min-width:38px;display:grid;place-items:center;border-radius:11px;background:var(--gold);color:var(--navy);font-size:15px;font-weight:900}
        .profile-info strong{display:block;color:#fff;font-size:11px;font-weight:800}
        .profile-info small{display:block;color:#A9B8CC;font-size:10px;margin-top:4px}
        .logout-button{width:100%;min-height:42px;display:flex;justify-content:center;align-items:center;gap:10px;border:0;border-radius:11px;background:#2B4161;color:#fff;font-size:11px;font-weight:800;cursor:pointer}
        .mobile-menu-button{display:none;position:fixed;top:15px;left:15px;z-index:1100;width:43px;height:43px;border:0;border-radius:11px;background:var(--navy);color:#fff;font-size:17px;cursor:pointer}
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(10,20,35,.5);z-index:900}
        .sidebar-overlay.show{display:block}

        /* main */
        .main{width:calc(100% - 245px);max-width:1600px;margin-left:245px;padding:34px 40px 55px;min-height:100vh}
        .topbar{display:flex;justify-content:flex-end;align-items:center;gap:12px;margin-bottom:28px;flex-wrap:wrap}
        .date-display{display:flex;align-items:center;gap:9px;background:#fff;border:1px solid var(--border);border-radius:11px;padding:12px 15px;font-size:11px;font-weight:700;color:var(--navy)}
        .date-display i{color:var(--gold)}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:13px 19px;border:none;border-radius:10px;font-size:12px;font-weight:800;cursor:pointer;transition:.25s}
        .btn-primary{background:var(--gold);color:var(--navy);box-shadow:0 5px 15px rgba(217,169,40,.22)}
        .btn-primary:hover{background:#e8b83c;transform:translateY(-3px)}
        .btn-dark{background:var(--navy);color:#fff}
        .btn-dark:hover{background:var(--navy-light);transform:translateY(-2px)}
        .btn-light{background:#fff;border:1px solid var(--border);color:var(--navy)}
        .btn-light:hover{background:#f1f2f5}
        .btn-danger{background:#fff0f0;border:1px solid #f2cece;color:var(--red)}
        .btn-sm{padding:9px 13px;font-size:11px}

        .alert{padding:14px 17px;border-radius:11px;margin-bottom:22px;font-size:12px;font-weight:600;display:flex;align-items:center;gap:10px}
        .alert-success{color:#126b49;background:#e7f7ef;border:1px solid #c8ebd9}
        .alert-error{color:#a92e2e;background:#fff0f0;border:1px solid #f2cece}

        .inventory-intro{position:relative;overflow:hidden;display:flex;justify-content:space-between;align-items:center;gap:20px;padding:25px 28px;margin-bottom:25px;border-radius:16px;background:linear-gradient(115deg,#192e50,#304b70);color:#fff;box-shadow:0 10px 25px rgba(25,46,80,.12)}
        .intro-label{display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,.11);color:#f7d77c;padding:7px 11px;border-radius:20px;font-size:9px;font-weight:800;letter-spacing:1px;margin-bottom:12px}
        .intro-content h2{font-size:21px;font-weight:900;letter-spacing:-.5px;margin-bottom:7px}
        .intro-content p{font-size:11px;color:#c8d4e4;line-height:1.7}
        .intro-decoration{width:75px;height:75px;border-radius:21px;background:rgba(217,169,40,.17);border:1px solid rgba(217,169,40,.35);display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:32px;transform:rotate(5deg)}

        .panel{background:#fff;border:1px solid var(--border);border-radius:17px;box-shadow:var(--shadow);overflow:hidden;margin-bottom:24px}
        .panel-header{padding:22px 26px;display:flex;justify-content:space-between;align-items:center;gap:18px;border-bottom:1px solid var(--border);flex-wrap:wrap}
        .panel-title h2{color:var(--navy);font-size:17px;font-weight:900;display:flex;align-items:center;gap:9px}
        .panel-title h2 i{color:var(--gold)}
        .panel-title p{color:var(--muted);font-size:10px;margin-top:7px}
        .panel-body{padding:22px 26px}
        .panel-footer{padding:16px 24px;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;background:#fcfcfd;border-top:1px solid var(--border)}

        .table-wrapper{width:100%;overflow-x:auto}
        table.data{width:100%;border-collapse:collapse;min-width:700px}
        table.data th{padding:14px 16px;text-align:left;color:#929baa;font-size:9px;font-weight:800;letter-spacing:.7px;text-transform:uppercase;border-bottom:1px solid var(--border);background:#fafbfc;white-space:nowrap}
        table.data td{padding:12px 16px;border-bottom:1px solid #f0f1f4;font-size:11px;vertical-align:middle}
        table.data tbody tr:hover{background:#fffdf7}

        .field label{display:block;font-size:9px;font-weight:800;color:#929baa;letter-spacing:.7px;margin-bottom:6px;text-transform:uppercase}
        .input,.field input,.field select,.field textarea,table.data input,table.data select{width:100%;height:40px;border:1px solid var(--border);border-radius:9px;padding:0 12px;font-size:11px;color:var(--text);background:#fcfcfd;outline:none;transition:.2s}
        .input:focus,.field input:focus,.field select:focus,table.data input:focus,table.data select:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(217,169,40,.1);background:#fff}
        .pill{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:20px;font-size:9px;font-weight:800}
        .pill.green{color:var(--green);background:#e9f7f0}
        .pill.red{color:var(--red);background:#fff0f0}
        .pill.orange{color:var(--orange);background:#fff4e5}
        .pill.gray{color:#647084;background:#f1f3f7}
        .muted{color:var(--muted)}
        .help{font-size:10px;color:var(--muted);line-height:1.7}
        .empty{padding:50px 20px;text-align:center;color:var(--muted);font-size:12px}

        @media(max-width:760px){
            .sidebar{transform:translateX(-100%)}.sidebar.open{transform:translateX(0)}
            .mobile-menu-button{display:flex;justify-content:center;align-items:center}
            .main{width:100%;margin-left:0;padding:75px 15px 35px}
            .date-display{display:none}
        }
        @yield('extra-css')
    </style>
    @include('partials.sidebar-styles')
</head>
<body>
<div class="app">
    <button class="mobile-menu-button" id="mobileMenuButton" type="button" aria-label="Open navigation"><i class="fa-solid fa-bars"></i></button>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @include('partials.sidebar')

    <main class="main">
        @hasSection('topbar')
            <header class="topbar">
                <div class="date-display"><i class="far fa-calendar"></i> {{ now()->format('F d, Y') }}</div>
                @yield('topbar')
            </header>
        @else
            <header class="topbar">
                <a href="{{ route('inventory.index') }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Back to Inventory</a>
                <div class="date-display"><i class="far fa-calendar"></i> {{ now()->format('F d, Y') }}</div>
            </header>
        @endif

        @if(session('success'))<div class="alert alert-success"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> {{ session('error') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i>
                <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    document.getElementById('mobileMenuButton')?.addEventListener('click', () => {
        sidebar?.classList.toggle('open'); overlay.classList.toggle('show');
    });
    overlay?.addEventListener('click', () => { sidebar?.classList.remove('open'); overlay.classList.remove('show'); });
</script>
@stack('scripts')
@if(request()->is('inventory/restock', 'inventory/stock-history', 'inventory/*/edit'))
<script>
window.addEventListener('load', () => {
    const all = [...document.querySelectorAll('body *')];
    const side = all.find(e => /main menu/i.test(e.textContent) && ['fixed', 'sticky'].includes(getComputedStyle(e).position))
        || document.querySelector('aside, .sidebar');
    if (side) side.style.setProperty('display', 'none', 'important');
    document.querySelectorAll('.fa-bars').forEach(i => (i.closest('button, a') || i).style.setProperty('display', 'none', 'important'));
    all.forEach(e => {
        const s = getComputedStyle(e);
        ['margin-left', 'padding-left'].forEach(p => {
            const v = parseFloat(s.getPropertyValue(p));
            if (v >= 200 && v <= 360) e.style.setProperty(p, p === 'padding-left' ? '24px' : '0', 'important');
        });
        if (s.display === 'grid' && side && e === side.parentElement) e.style.display = 'block';
    });
});
</script>
@endif
@if(request()->is('inventory/restock', 'inventory/stock-history', 'inventory/*/edit'))
<script>
/* center-page */
window.addEventListener('load', () => {
    let node = [...document.querySelectorAll('body *')].find(e => /main menu/i.test(e.textContent) && ['fixed', 'sticky'].includes(getComputedStyle(e).position))
        || document.querySelector('aside, .sidebar');
    let main = null;
    while (node && node !== document.body && !main) {
        main = [...node.parentElement.children].find(e => e !== node && !['SCRIPT', 'STYLE'].includes(e.tagName) && e.offsetWidth > 500);
        node = node.parentElement;
    }
    if (!main) return;
    const set = (p, v) => main.style.setProperty(p, v, 'important');
    set('box-sizing', 'border-box');
    set('width', '100%');
    set('max-width', '1300px');
    set('margin', '0 auto');
    set('padding-left', '32px');
    set('padding-right', '32px');
});
</script>
@endif

<style>
/* readable-text */
@media screen and (max-width:1024px){
    img{max-width:100%}
    input,select,textarea,button{font-size:16px!important;min-height:44px}
    table{display:block;max-width:100%;overflow-x:auto}
    th,td{white-space:nowrap}
}
</style>
<script>
window.addEventListener('load', () => {
    const grow = () => document.querySelectorAll('body *').forEach(e => {
        if (['SCRIPT', 'STYLE', 'I', 'svg'].includes(e.tagName) || e.closest('#sidebar, .sb-mobile-toggle')) return;
        const hasText = [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim());
        if (hasText && parseFloat(getComputedStyle(e).fontSize) < 14) e.style.setProperty('font-size', '14px', 'important');
    });
    grow();
    setTimeout(grow, 800);
});
</script>
</body>
</html>
