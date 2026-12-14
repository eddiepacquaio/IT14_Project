{{-- Button to hide and show the side menu on wider screens. Phones keep their own menu. --}}
<button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Hide side menu">
    <i class="fa-solid fa-bars"></i>
</button>

<style>
    .sidebar-toggle { display: none; }

    @media screen and (min-width: 761px) {
        .sidebar-toggle {
            display: grid;
            place-items: center;
            position: fixed;
            top: 14px;
            left: var(--sidebar-edge, 245px);
            transform: translateX(-50%);
            z-index: 2000;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 10px;
            background: #172b4d;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .25);
            cursor: pointer;
            transition: left .25s ease;
        }

        .sidebar { transition: transform .25s ease, visibility .25s; }
        .main { transition: margin-left .25s ease, width .25s ease; }

        body.sidebar-hidden .sidebar { transform: translateX(-100%); visibility: hidden; }
        body.sidebar-hidden .main {
            margin-left: 0 !important;
            width: 100% !important;
            padding-left: 68px !important;
        }
        body.sidebar-hidden .sidebar-toggle { left: 34px; }
    }
</style>

<script>
    (function () {
        const button = document.getElementById('sidebarToggle');
        const menu = document.querySelector('.sidebar');
        const key = 'sidebarHidden';

        function placeButton() {
            document.body.style.setProperty('--sidebar-edge', menu.offsetWidth + 'px');
        }

        function setHidden(hidden) {
            document.body.classList.toggle('sidebar-hidden', hidden);
            button.setAttribute('aria-label', hidden ? 'Show side menu' : 'Hide side menu');
        }

        // Remember the choice when moving between pages.
        try { setHidden(localStorage.getItem(key) === '1'); } catch (e) {}
        placeButton();
        window.addEventListener('resize', placeButton);

        button.addEventListener('click', function () {
            const hidden = !document.body.classList.contains('sidebar-hidden');
            setHidden(hidden);
            try { localStorage.setItem(key, hidden ? '1' : '0'); } catch (e) {}
        });
    })();
</script>
