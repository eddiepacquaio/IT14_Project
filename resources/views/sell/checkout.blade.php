{{--
    resources/views/sell/checkout.blade.php  (checkout MODAL partial)
    Included by sell/index.blade.php with:  @include('sell.checkout')
--}}


<style>
    .checkout-button {
        border: none;
        cursor: pointer;
        font-family: inherit;
    }

    .co-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1000;
        background: rgba(15, 25, 45, .55);
        backdrop-filter: blur(2px);
        padding: 24px 16px;
        overflow-y: auto;
    }

    .co-overlay.show {
        display: flex;
        align-items: flex-start;
        justify-content: center;
    }

    .co-modal {
        width: 100%;
        max-width: 920px;
        margin: auto;
        background: #f8f7f2;
        border-radius: 18px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, .3);
        animation: coPop .22s ease;
    }

    @keyframes coPop {
        from { opacity: 0; transform: translateY(14px) scale(.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .co-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 26px;
        background: var(--navy-dark);
        color: white;
        border-radius: 18px 18px 0 0;
    }

    .co-header h2 {
        font-size: 17px;
        font-weight: 900;
        letter-spacing: -.4px;
    }

    .co-header h2 i { color: var(--gold); margin-right: 9px; }

    .co-close {
        width: 34px;
        height: 34px;
        border: none;
        border-radius: 9px;
        background: rgba(255, 255, 255, .1);
        color: white;
        font-size: 15px;
        cursor: pointer;
        transition: .2s;
    }

    .co-close:hover { background: rgba(255, 255, 255, .2); color: var(--gold); }

    .co-body {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(280px, .9fr);
        gap: 20px;
        padding: 22px 26px 26px;
        align-items: start;
    }

    .co-col { display: grid; gap: 18px; }

    .co-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .co-panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 18px;
        border-bottom: 1px solid var(--border);
        font-size: 13px;
        font-weight: 900;
        color: var(--navy);
    }

    .co-panel-head i { color: var(--gold); margin-right: 8px; }

    .co-count {
        background: #f6e8b9;
        color: #805d09;
        padding: 5px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 900;
    }

    .co-panel-body { padding: 16px 18px; }

    .co-items { max-height: 260px; overflow-y: auto; }

    .co-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f0f1f4;
    }

    .co-item:first-child { padding-top: 0; }
    .co-item:last-child { border-bottom: 0; padding-bottom: 0; }

    .co-item-info { display: flex; align-items: center; gap: 12px; min-width: 0; }

    .co-item-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        background: #f4f1e7;
        color: var(--navy);
        border-radius: 11px;
        font-size: 15px;
    }

    .co-item-name { font-size: 12px; font-weight: 800; color: var(--navy); overflow-wrap: anywhere; }
    .co-item-meta { font-size: 11px; color: var(--muted); margin-top: 4px; }
    .co-item-total { font-size: 12px; font-weight: 900; color: var(--navy); white-space: nowrap; }

    /* PAYMENT TYPE */
    .co-pay-options { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .co-pay-option { position: relative; }
    .co-pay-option input { position: absolute; opacity: 0; pointer-events: none; }

    .co-pay-card {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        min-height: 92px;
        padding: 14px;
        border: 2px solid var(--border);
        border-radius: 13px;
        background: white;
        cursor: pointer;
        transition: .2s;
    }

    .co-pay-card:hover { border-color: var(--gold); transform: translateY(-2px); }

    .co-pay-option input:checked + .co-pay-card {
        border-color: var(--gold);
        background: #fffcf3;
        box-shadow: 0 0 0 3px rgba(217, 169, 40, .12);
    }

    .co-pay-icon {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: var(--navy);
        color: var(--gold);
        font-size: 14px;
    }

    .co-pay-name { font-size: 12px; font-weight: 900; color: var(--navy); }
    .co-pay-desc { font-size: 10px; color: var(--muted); line-height: 1.5; margin-top: 5px; }

    /* CASH / DEBTOR SECTIONS */
    .co-section {
        display: none;
        margin-top: 18px;
        padding: 16px;
        border-radius: 13px;
    }

    .co-section.show { display: block; animation: coPop .22s ease; }
    .co-cash { background: #f1f8f4; border: 1px solid #cfe9da; }
    .co-debtor { background: #fffaef; border: 1px solid #f1dfad; }

    .co-label { display: block; font-size: 11px; font-weight: 900; color: var(--navy); margin-bottom: 9px; }
    .co-label span { color: var(--red); }

    .co-money-wrap { position: relative; }

    .co-money-wrap .co-peso {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-weight: 900;
        color: var(--navy);
        font-size: 15px;
    }

    .co-input,
    .co-select {
        width: 100%;
        border: 1px solid #d8e6dd;
        background: white;
        border-radius: 10px;
        outline: none;
        color: var(--navy);
        font-family: inherit;
        font-weight: 700;
        transition: .2s;
    }

    .co-input { padding: 13px 14px 13px 32px; font-size: 16px; }
    .co-select { padding: 13px 14px; font-size: 12px; border-color: #e8d8af; }

    .co-input:focus,
    .co-select:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(217, 169, 40, .13);
    }

    .co-quick { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 10px; }

    .co-quick button {
        border: 1px solid #cfe0d6;
        background: white;
        color: var(--navy);
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        font-family: inherit;
        cursor: pointer;
        transition: .2s;
    }

    .co-quick button:hover { border-color: var(--gold); background: #fff5d9; }

    .co-change-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 14px;
        padding: 12px 14px;
        background: white;
        border: 1px dashed #b9d9c7;
        border-radius: 10px;
    }

    .co-change-label { font-size: 11px; font-weight: 800; color: #277653; }
    .co-change-value { font-size: 20px; font-weight: 900; color: #187548; letter-spacing: -.5px; }

    .co-change-box.short { border-color: #f0b9b5; background: #fff7f6; }
    .co-change-box.short .co-change-label,
    .co-change-box.short .co-change-value { color: var(--red); }

    .co-hint { font-size: 10px; margin-top: 8px; color: #876a2a; line-height: 1.5; }

    /* SUMMARY */
    .co-summary { position: sticky; top: 0; }
    .co-sum-body { padding: 18px; }

    .co-sum-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 13px;
        font-size: 12px;
        color: var(--muted);
    }

    .co-sum-row strong { color: var(--navy); font-weight: 800; }
    .co-sum-divider { border: 0; border-top: 1px dashed #d9dde4; margin: 16px 0; }
    .co-total-row { margin-bottom: 0; align-items: flex-end; }
    .co-total-row > span { color: var(--navy); font-weight: 900; font-size: 13px; }
    .co-total-amount { font-size: 24px !important; font-weight: 900; letter-spacing: -1px; }

    .co-complete {
        width: 100%;
        margin-top: 18px;
        border: 0;
        background: var(--gold);
        color: var(--navy-dark);
        padding: 15px;
        border-radius: 11px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 900;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        box-shadow: 0 6px 16px rgba(217, 169, 40, .25);
        transition: .2s;
    }

    .co-complete:hover:not(:disabled) { background: #edc04d; transform: translateY(-2px); }
    .co-complete:disabled { opacity: .55; cursor: not-allowed; box-shadow: none; }

    .co-cancel {
        width: 100%;
        margin-top: 10px;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: white;
        color: var(--muted);
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .co-cancel:hover { border-color: var(--navy); color: var(--navy); }

    @media (max-width: 800px) {
        .co-body { grid-template-columns: 1fr; padding: 16px; }
        .co-summary { position: static; }
        .co-header { padding: 16px 18px; }
    }

    @media (max-width: 520px) {
        .co-pay-options { grid-template-columns: 1fr; }
        .co-pay-card { min-height: auto; }
    }
</style>

<!-- CHECKOUT MODAL -->
<div class="co-overlay" id="checkoutModal" aria-hidden="true">
    <div class="co-modal" role="dialog" aria-modal="true" aria-labelledby="coTitle">

        <div class="co-header">
            <h2 id="coTitle"><i class="fa-solid fa-receipt"></i> Complete Your Checkout</h2>
            <button type="button" class="co-close" id="closeCheckoutModal" title="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('sell.complete') }}" method="POST" id="checkoutForm">
            @csrf

            <div class="co-body">

                <!-- LEFT -->
                <div class="co-col">

                    <!-- ORDER ITEMS -->
                    <section class="co-panel">
                        <div class="co-panel-head">
                            <span><i class="fa-solid fa-bag-shopping"></i> Order Items</span>
                            <span class="co-count">
                                {{ count($cart) }} {{ count($cart) === 1 ? 'ITEM' : 'ITEMS' }}
                            </span>
                        </div>

                        <div class="co-panel-body co-items">
                            @foreach($cart as $item)
                                <div class="co-item">
                                    <div class="co-item-info">
                                        <div class="co-item-icon"><i class="fa-solid fa-box"></i></div>
                                        <div>
                                            <div class="co-item-name">{{ $item['name'] ?? 'Product' }}</div>
                                            <div class="co-item-meta">
                                                {{ number_format((float) ($item['quantity'] ?? 0), 0) }}
                                                {{ $item['unit'] ?? 'pcs' }}
                                                × ₱{{ number_format((float) ($item['price'] ?? 0), 2) }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="co-item-total">
                                        ₱{{ number_format((float) ($item['price'] ?? 0) * (float) ($item['quantity'] ?? 0), 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- PAYMENT METHOD -->
                    <section class="co-panel">
                        <div class="co-panel-head">
                            <span><i class="fa-solid fa-wallet"></i> Payment Method</span>
                        </div>

                        <div class="co-panel-body">

                            <div class="co-pay-options">

                                <label class="co-pay-option">
                                    <input type="radio" name="payment_type" value="cash"
                                        {{ old('payment_type', 'cash') === 'cash' ? 'checked' : '' }} required>
                                    <div class="co-pay-card">
                                        <div class="co-pay-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                                        <div>
                                            <div class="co-pay-name">Cash Payment</div>
                                            <div class="co-pay-desc">Customer pays the full amount immediately.</div>
                                        </div>
                                    </div>
                                </label>

                                <label class="co-pay-option">
                                    <input type="radio" name="payment_type" value="credit"
                                        {{ old('payment_type') === 'credit' ? 'checked' : '' }} required>
                                    <div class="co-pay-card">
                                        <div class="co-pay-icon"><i class="fa-solid fa-handshake"></i></div>
                                        <div>
                                            <div class="co-pay-name">Utang / Credit</div>
                                            <div class="co-pay-desc">Record the transaction under a debtor's account.</div>
                                        </div>
                                    </div>
                                </label>

                            </div>

                            <!-- CASH: AMOUNT RECEIVED + CHANGE -->
                            <div class="co-section co-cash" id="cashSection">
                                <label for="amount_received" class="co-label">
                                    Amount Received <span>*</span>
                                </label>

                                <div class="co-money-wrap">
                                    <span class="co-peso">₱</span>
                                    <input
                                        type="number"
                                        name="amount_received"
                                        id="amount_received"
                                        class="co-input"
                                        min="0"
                                        step="0.01"
                                        inputmode="decimal"
                                        placeholder="0.00"
                                        value="{{ old('amount_received') }}"
                                        autocomplete="off"
                                    >
                                </div>

                                <div class="co-quick">
                                    <button type="button" data-quick="exact">Exact</button>
                                    <button type="button" data-quick="50">₱50</button>
                                    <button type="button" data-quick="100">₱100</button>
                                    <button type="button" data-quick="500">₱500</button>
                                    <button type="button" data-quick="1000">₱1,000</button>
                                </div>

                                <div class="co-change-box" id="changeBox">
                                    <span class="co-change-label" id="changeLabel">Change</span>
                                    <span class="co-change-value" id="changeValue">₱0.00</span>
                                </div>
                            </div>

                            <!-- CREDIT: DEBTOR -->
                            <div class="co-section co-debtor" id="debtorSection">
                                <label for="debtor_id" class="co-label">
                                    Select Debtor <span>*</span>
                                </label>

                                <select name="debtor_id" id="debtor_id" class="co-select">
                                    <option value="">Choose a debtor...</option>

                                    @foreach($debtors as $debtor)
                                        <option value="{{ $debtor->id }}"
                                            {{ (string) old('debtor_id') === (string) $debtor->id ? 'selected' : '' }}>
                                            {{ $debtor->full_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @if(count($debtors) === 0)
                                    <div class="co-hint">No debtors found. Add a debtor before completing an Utang transaction.</div>
                                @else
                                    <div class="co-hint">
                                        <i class="fa-solid fa-circle-info"></i>
                                        Select the customer whose account will receive this credit transaction.
                                    </div>
                                @endif
                            </div>

                        </div>
                    </section>
                </div>

                <!-- RIGHT: SUMMARY -->
                <div class="co-col">
                    <section class="co-panel co-summary">
                        <div class="co-panel-head">
                            <span><i class="fa-solid fa-receipt"></i> Order Summary</span>
                        </div>

                        <div class="co-sum-body">

                            <div class="co-sum-row">
                                <span>Subtotal</span>
                                <strong>₱{{ number_format((float) $total, 2) }}</strong>
                            </div>

                            <div class="co-sum-row">
                                <span>Discount</span>
                                <strong>₱0.00</strong>
                            </div>

                            <hr class="co-sum-divider">

                            <div class="co-sum-row co-total-row">
                                <span>Total Amount</span>
                                <strong class="co-total-amount">₱{{ number_format((float) $total, 2) }}</strong>
                            </div>

                            <div class="co-sum-row" id="sumReceivedRow" style="margin-top:16px;">
                                <span>Amount Received</span>
                                <strong id="sumReceived">₱0.00</strong>
                            </div>

                            <div class="co-sum-row" id="sumChangeRow" style="margin-bottom:0;">
                                <span>Change</span>
                                <strong id="sumChange">₱0.00</strong>
                            </div>

                            <button type="submit" class="co-complete" id="completeButton">
                                <i class="fa-solid fa-circle-check"></i>
                                Complete Transaction
                            </button>

                            <button type="button" class="co-cancel" id="cancelCheckoutModal">
                                <i class="fa-solid fa-arrow-left"></i> Back to Sale
                            </button>
                        </div>
                    </section>
                </div>

            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const TOTAL = Number(@json((float) $total));

    const modal         = document.getElementById('checkoutModal');
    const openBtn       = document.getElementById('openCheckoutModal');
    const closeBtn      = document.getElementById('closeCheckoutModal');
    const cancelBtn     = document.getElementById('cancelCheckoutModal');
    const form          = document.getElementById('checkoutForm');
    const completeBtn   = document.getElementById('completeButton');

    const cashSection   = document.getElementById('cashSection');
    const debtorSection = document.getElementById('debtorSection');
    const amountInput   = document.getElementById('amount_received');
    const debtorSelect  = document.getElementById('debtor_id');

    const changeBox     = document.getElementById('changeBox');
    const changeLabel   = document.getElementById('changeLabel');
    const changeValue   = document.getElementById('changeValue');

    const sumReceivedRow = document.getElementById('sumReceivedRow');
    const sumChangeRow   = document.getElementById('sumChangeRow');
    const sumReceived    = document.getElementById('sumReceived');
    const sumChange      = document.getElementById('sumChange');

    const peso = function (n) {
        return '₱' + Number(n).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    };

    const paymentType = function () {
        const checked = document.querySelector('input[name="payment_type"]:checked');
        return checked ? checked.value : 'cash';
    };

    function openModal() {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        refresh();
    }

    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function refresh() {
        const type = paymentType();
        const isCash = type === 'cash';

        cashSection.classList.toggle('show', isCash);
        debtorSection.classList.toggle('show', !isCash);
        sumReceivedRow.style.display = isCash ? 'flex' : 'none';
        sumChangeRow.style.display   = isCash ? 'flex' : 'none';

        amountInput.required = isCash;
        debtorSelect.required = !isCash;

        if (isCash) {
            const received = parseFloat(amountInput.value) || 0;
            const diff = Math.round((received - TOTAL) * 100) / 100;
            const enough = received >= TOTAL && received > 0;

            sumReceived.textContent = peso(received);

            if (received === 0) {
                changeBox.classList.remove('short');
                changeLabel.textContent = 'Change';
                changeValue.textContent = peso(0);
                sumChange.textContent = peso(0);
            } else if (enough) {
                changeBox.classList.remove('short');
                changeLabel.textContent = 'Change';
                changeValue.textContent = peso(diff);
                sumChange.textContent = peso(diff);
            } else {
                changeBox.classList.add('short');
                changeLabel.textContent = 'Insufficient — short by';
                changeValue.textContent = peso(Math.abs(diff));
                sumChange.textContent = peso(0);
            }

            completeBtn.disabled = !enough;
        } else {
            completeBtn.disabled = false;
        }
    }

    // Open / close
    if (openBtn) openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
    });

    // Payment type + inputs
    document.querySelectorAll('input[name="payment_type"]').forEach(function (r) {
        r.addEventListener('change', refresh);
    });

    amountInput.addEventListener('input', refresh);

    document.querySelectorAll('[data-quick]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const v = btn.dataset.quick;
            amountInput.value = v === 'exact'
                ? TOTAL.toFixed(2)
                : (parseFloat(amountInput.value || 0) + parseFloat(v)).toFixed(2);
            refresh();
        });
    });

    // Submit
    form.addEventListener('submit', function (e) {
        if (paymentType() === 'cash') {
            const received = parseFloat(amountInput.value) || 0;
            if (received < TOTAL) {
                e.preventDefault();
                amountInput.focus();
                return;
            }
        } else if (debtorSelect.value === '') {
            e.preventDefault();
            debtorSelect.reportValidity();
            return;
        }

        completeBtn.disabled = true;
        completeBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing Transaction...';
    });

    refresh();

    // Reopen the modal if the server sent back validation errors
    @if($errors->any() && session()->hasOldInput())
        openModal();
    @endif
});
</script>