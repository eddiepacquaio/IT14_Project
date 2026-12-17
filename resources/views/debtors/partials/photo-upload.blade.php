{{-- tt-limit-start --}}
<section class="tt-credit">
    <label for="credit_limit">Utang limit (credit limit) *</label>
    <div class="tt-credit__row">
        <span>&#8369;</span>
        <input type="number" id="credit_limit" name="credit_limit" min="0" step="0.01" required
               inputmode="decimal" placeholder="0.00"
               value="{{ old('credit_limit', data_get($debtor ?? null, 'credit_limit')) }}">
    </div>
    <div class="tt-credit__chips">
        @foreach ([500, 1000, 2000, 5000] as $amount)
            <button type="button" data-amount="{{ $amount }}">&#8369;{{ number_format($amount) }}</button>
        @endforeach
    </div>
    <small>Pinakadako nga utang nga itugot niining customer.</small>
    @error('credit_limit') <small>{{ $message }}</small> @enderror
</section>
<style>
    .tt-credit { margin-top:24px; padding:22px; border-radius:16px; background:#1f3a5f; color:#fff; }
    .tt-credit label { display:block; font-weight:700; font-size:17px; margin-bottom:10px; color:#fff; }
    .tt-credit__row { display:flex; align-items:center; gap:12px; font-size:26px; font-weight:700; }
    .tt-credit__row input { flex:1; min-width:0; height:56px; padding:0 16px; border:3px solid #c9a227;
        border-radius:12px; background:#fff; color:#1f3a5f; font-size:24px; font-weight:700; }
    .tt-credit__chips { display:flex; gap:10px; flex-wrap:wrap; margin:14px 0 10px; }
    .tt-credit__chips button { flex:1; min-width:90px; height:42px; border:2px solid #c9a227; border-radius:10px;
        background:transparent; color:#fff; font-weight:700; cursor:pointer; }
    .tt-credit__chips button:hover { background:#c9a227; color:#1f3a5f; }
    .tt-credit small { display:block; }
</style>
<script>
document.querySelectorAll('.tt-credit [data-amount]').forEach(function (b) {
    b.addEventListener('click', function () {
        document.getElementById('credit_limit').value = b.dataset.amount;
    });
});
window.addEventListener('load', function () {
    document.querySelectorAll('button, a, label, [role=button]').forEach(function (el) {
        var r = el.getBoundingClientRect();
        if (r.width > 0 && r.width <= 70 && r.left < 60 && r.top < 100) {
            el.style.setProperty('display', 'none', 'important');
        }
    });
});
</script>
{{-- tt-limit-end --}}

@php
    $photoFields = [
        [
            'key'      => 'profile_photo',
            'label'    => 'Profile picture',
            'hint'     => 'A clear photo of the customer',
            'icon'     => 'fa-user',
            'existing' => data_get($debtor ?? null, 'profile_photo_uri'),
        ],
        [
            'key'      => 'id_photo',
            'label'    => 'ID picture',
            'hint'     => 'Front of a valid ID',
            'icon'     => 'fa-id-card',
            'existing' => data_get($debtor ?? null, 'id_photo_uri'),
        ],
    ];
@endphp

<section class="tt-photos">
    <div class="tt-photos__head">
        <span class="tt-photos__icon"><i class="fa-solid fa-camera"></i></span>
        <div>
            <div class="tt-photos__title">Photos</div>
            <div class="tt-photos__sub">JPG, PNG or WEBP, up to 4 MB each. Files are renamed after the debtor.</div>
        </div>
    </div>

    <div class="tt-photos__grid">
        @foreach ($photoFields as $f)
            <div class="tt-photo" data-photo>
                <div class="tt-photo__label">{{ $f['label'] }}</div>

                <div class="tt-photo__frame">
                    <img class="tt-photo__img"
                         alt="{{ $f['label'] }}"
                         data-original="{{ $f['existing'] ? asset($f['existing']) : '' }}"
                         @if ($f['existing']) src="{{ asset($f['existing']) }}" @else hidden @endif>
                    <div class="tt-photo__empty" @if ($f['existing']) hidden @endif>
                        <i class="fa-solid {{ $f['icon'] }}"></i>
                        <span>{{ $f['hint'] }}</span>
                    </div>
                </div>

                <input type="file"
                       id="{{ $f['key'] }}"
                       name="{{ $f['key'] }}"
                       accept="image/jpeg,image/png,image/webp"
                       hidden>
                <input type="hidden" name="remove_{{ $f['key'] }}" value="0" data-remove-flag>

                <div class="tt-photo__actions">
                    <button type="button" class="tt-btn tt-btn--soft" data-choose>
                        <i class="fa-solid fa-upload"></i> Choose photo
                    </button>
                    <button type="button" class="tt-btn tt-btn--ghost" data-clear @if (!$f['existing']) hidden @endif>
                        <i class="fa-solid fa-trash-can"></i> Remove
                    </button>
                </div>

                <p class="tt-photo__name" data-name>{{ $f['existing'] ? basename($f['existing']) : 'No file chosen' }}</p>

                @error($f['key'])
                    <p class="tt-photo__error">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
    </div>
</section>

<div class="tt-actions">
    <a href="{{ route('debtors.index') }}" class="tt-btn tt-btn--ghost">
        <i class="fa-solid fa-arrow-left"></i> Cancel
    </a>
    <div class="tt-actions__right">
        <button type="reset" class="tt-btn tt-btn--soft">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </button>
        <button type="submit" class="tt-btn tt-btn--primary">
            <i class="fa-solid fa-floppy-disk"></i> Save debtor
        </button>
    </div>
</div>

<style>
    .tt-photos, .tt-actions { --tt-navy:#1f3a5f; --tt-gold:#c9a227; --tt-line:#e7e2d6; --tt-bg:#fbf9f4; }
    .tt-photos [hidden], .tt-actions [hidden] { display:none !important; }

    .tt-photos { margin-top:28px; padding-top:24px; border-top:1px solid var(--tt-line); }
    .tt-photos__head { display:flex; align-items:center; gap:14px; margin-bottom:18px; }
    .tt-photos__icon { width:44px; height:44px; border-radius:12px; display:grid; place-items:center;
        background:#f6ecd0; color:var(--tt-gold); font-size:18px; flex:none; }
    .tt-photos__title { font-weight:700; font-size:16px; color:var(--tt-navy); }
    .tt-photos__sub { font-size:12.5px; color:#7a8699; margin-top:2px; }

    .tt-photos__grid { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:20px; }
    @media (max-width:760px) { .tt-photos__grid { grid-template-columns:1fr; } }

    .tt-photo { background:var(--tt-bg); border:1px solid var(--tt-line); border-radius:16px; padding:16px;
        display:flex; flex-direction:column; gap:12px; }
    .tt-photo__label { font-weight:600; font-size:13px; color:var(--tt-navy); }
    .tt-photo__frame { height:210px; border:2px dashed #d8d1bf; border-radius:12px; background:#fff;
        display:grid; place-items:center; overflow:hidden; }
    .tt-photo__img { width:100%; height:100%; object-fit:cover; display:block; }
    .tt-photo__empty { display:flex; flex-direction:column; align-items:center; gap:8px; color:#9aa5b6; font-size:13px; }
    .tt-photo__empty i { font-size:34px; color:#cdbf94; }
    .tt-photo__actions { display:flex; gap:10px; flex-wrap:wrap; }
    .tt-photo__name { margin:0; font-size:12px; color:#7a8699; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .tt-photo__error { margin:0; font-size:12.5px; color:#c0392b; }

    .tt-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:42px; padding:0 18px;
        border-radius:12px; border:1px solid transparent; font:inherit; font-weight:600; font-size:13.5px;
        cursor:pointer; text-decoration:none; transition:transform .12s, box-shadow .12s, background .12s; }
    .tt-btn:hover { transform:translateY(-1px); }
    .tt-btn--primary { background:var(--tt-navy); color:#fff; box-shadow:0 6px 16px rgba(31,58,95,.25); }
    .tt-btn--primary:hover { background:#17304f; }
    .tt-btn--soft { background:#f6ecd0; color:#7a5d00; }
    .tt-btn--soft:hover { background:#f0e2b3; }
    .tt-btn--ghost { background:#fff; color:var(--tt-navy); border-color:var(--tt-line); }
    .tt-btn--ghost:hover { background:#f5f2ea; }

    .tt-actions { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;
        margin-top:26px; padding-top:20px; border-top:1px solid var(--tt-line); }
    .tt-actions__right { display:flex; gap:12px; flex-wrap:wrap; }
    @media (max-width:520px) { .tt-actions, .tt-actions__right { width:100%; } .tt-actions .tt-btn { flex:1; } }
</style>

<script>
(function () {
    var MAX = 4 * 1024 * 1024;
    var OK  = ['image/jpeg', 'image/png', 'image/webp'];

    document.querySelectorAll('[data-photo]').forEach(function (box) {
        var input    = box.querySelector('input[type=file]');
        var img      = box.querySelector('.tt-photo__img');
        var empty    = box.querySelector('.tt-photo__empty');
        var nameEl   = box.querySelector('[data-name]');
        var chooseEl = box.querySelector('[data-choose]');
        var clearEl  = box.querySelector('[data-clear]');
        var flag     = box.querySelector('[data-remove-flag]');
        var original = img.getAttribute('data-original') || '';
        var originalName = nameEl.textContent;

        function show(src) {
            if (src) { img.src = src; img.hidden = false; empty.hidden = true; }
            else     { img.removeAttribute('src'); img.hidden = true; empty.hidden = false; }
        }

        chooseEl.addEventListener('click', function () { input.click(); });

        input.addEventListener('change', function () {
            var f = input.files[0];
            if (!f) { return; }
            if (OK.indexOf(f.type) === -1) { alert('Please choose a JPG, PNG or WEBP image.'); input.value = ''; return; }
            if (f.size > MAX)              { alert('That photo is larger than 4 MB.');         input.value = ''; return; }

            var r = new FileReader();
            r.onload = function (e) { show(e.target.result); };
            r.readAsDataURL(f);

            nameEl.textContent = f.name;
            clearEl.hidden = false;
            flag.value = '0';
        });

        clearEl.addEventListener('click', function () {
            input.value = '';
            show('');
            nameEl.textContent = 'No file chosen';
            clearEl.hidden = true;
            if (original) { flag.value = '1'; }
        });

        if (input.form) {
            input.form.setAttribute('enctype', 'multipart/form-data');
            input.form.addEventListener('reset', function () {
                setTimeout(function () {
                    show(original);
                    nameEl.textContent = originalName;
                    clearEl.hidden = !original;
                    flag.value = '0';
                }, 0);
            });
        }
    });
})();
</script>