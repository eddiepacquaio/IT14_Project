{{-- resources/views/debtors/partials/action-modal.blade.php --}}
<style>
    .tt-overlay {
        position: fixed; inset: 0; z-index: 9999;
        display: none; align-items: center; justify-content: center;
        padding: 20px;
        background: rgba(15,30,48,.68);
        backdrop-filter: blur(5px);
    }
    .tt-overlay.active { display: flex; }
    .tt-modal {
        width: 100%; max-width: 1180px; height: 92vh;
        display: flex; flex-direction: column; overflow: hidden;
        border-radius: 20px; background: #F5F4EF;
        box-shadow: 0 25px 70px rgba(0,0,0,.25);
    }
    .tt-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 20px; background: #fff; border-bottom: 1px solid #E8EBEF;
    }
    .tt-head h2 { color: #172D48; font: 800 16px 'Manrope', sans-serif; }
    .tt-close {
        width: 35px; height: 35px; cursor: pointer; font-size: 21px;
        border: 1px solid #E7EAF0; border-radius: 10px;
        background: #fff; color: #172D48;
    }
    .tt-close:hover { background: #FDF0F0; color: #C04444; }
    .tt-body { position: relative; flex: 1; }
    .tt-body iframe { width: 100%; height: 100%; border: 0; }
    .tt-loading {
        position: absolute; inset: 0; display: grid; place-items: center;
        background: #F5F4EF; color: #8995A4; font-size: 12px; font-weight: 700;
    }
    .tt-loading[hidden] { display: none; }
    @media (max-width: 600px) {
        .tt-overlay { padding: 0; }
        .tt-modal { height: 100%; height: 100dvh; border-radius: 0; }
    }
</style>

<div class="tt-overlay" id="ttOverlay" aria-hidden="true">
    <div class="tt-modal" role="dialog" aria-modal="true" aria-labelledby="ttTitle">
        <div class="tt-head">
            <h2 id="ttTitle"></h2>
            <button type="button" class="tt-close" id="ttClose" aria-label="Close">&times;</button>
        </div>
        <div class="tt-body">
            <iframe id="ttFrame" title="Customer form"></iframe>
            <div class="tt-loading" id="ttLoading">Loading...</div>
        </div>
    </div>
</div>

<script>
(function () {
    const overlay = document.getElementById('ttOverlay');
    const frame = document.getElementById('ttFrame');
    const loading = document.getElementById('ttLoading');
    const title = document.getElementById('ttTitle');
    const showPath = new URL(@json(route('debtors.show', $debtor->id)), location.href).pathname;

    let formPath = '';
    let submitted = false;

    // Itago ang header, back link ug footer sa sulod sa modal
    const hideCss = `
        .topbar, .back-link, .breadcrumb, .footer, .scroll-top { display: none !important; }
        .page { margin-top: 20px !important; margin-bottom: 20px !important; }
        .side-column { top: 10px !important; }
    `;

    function openModal(url, heading) {
        formPath = new URL(url, location.href).pathname;
        submitted = false;
        title.textContent = heading;
        loading.hidden = false;
        frame.src = url;
        overlay.classList.add('active');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        // Kung naay na-submit, i-reload para updated ang balance
        if (submitted) {
            location.reload();
            return;
        }
        overlay.classList.remove('active');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        formPath = '';
        frame.src = 'about:blank';
    }

    frame.addEventListener('load', function () {
        if (!formPath) return;

        let doc, path;
        try {
            doc = frame.contentDocument;
            path = frame.contentWindow.location.pathname;
        } catch (e) {
            return;
        }
        if (!doc || path === 'blank') return;

        // Ni-redirect gikan sa form = human na
        if (path !== formPath) {
            const flash = doc.querySelector('.flash');
            if (flash) {
                sessionStorage.setItem('ttFlash', JSON.stringify({
                    type: flash.classList.contains('error') ? 'error' : 'success',
                    text: flash.lastElementChild.textContent.trim()
                }));
            }
            if (path === showPath) {
                location.reload();
            } else {
                location.href = frame.contentWindow.location.href;
            }
            return;
        }

        const style = doc.createElement('style');
        style.textContent = hideCss;
        doc.head.appendChild(style);

        // Cancel button sa sulod = isira ang modal
        doc.addEventListener('click', function (event) {
            const link = event.target.closest('a[href]');
            if (link && new URL(link.href).pathname === showPath) {
                event.preventDefault();
                closeModal();
            }
        });

        doc.addEventListener('submit', function (event) {
            setTimeout(function () {
                if (!event.defaultPrevented) submitted = true;
            }, 0);
        });

        doc.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeModal();
        });

        loading.hidden = true;
    });

    document.querySelectorAll('[data-modal-title]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            openModal(link.href, link.dataset.modalTitle);
        });
    });

    document.getElementById('ttClose').addEventListener('click', closeModal);

    overlay.addEventListener('click', function (event) {
        if (event.target === overlay) closeModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && overlay.classList.contains('active')) closeModal();
    });

    // Ipakita ang success/error message human mag-reload
    const saved = sessionStorage.getItem('ttFlash');
    if (saved) {
        sessionStorage.removeItem('ttFlash');
        const data = JSON.parse(saved);
        const box = document.createElement('div');
        box.className = 'flash ' + data.type;
        box.textContent = data.text;
        document.querySelector('.profile-card').before(box);
    }
})();
</script>