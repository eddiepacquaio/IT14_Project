
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#14263c">
<title>Add Credit | Track&Tally</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root {
    --navy:#192e49;
    --dark:#12243a;
    --navy-light:#304e6b;
    --gold:#c49a45;
    --gold-light:#fbf4e5;
    --cream:#f5f6f8;
    --white:#fff;
    --text:#26364a;
    --muted:#87919d;
    --border:#e8ebef;
    --green:#27834b;
    --red:#c84b4b;
    --shadow:0 8px 25px rgba(25,46,73,.06);
}

*{box-sizing:border-box}

body{
    margin:0;
    background:var(--cream);
    color:var(--text);
    font-family:'DM Sans',sans-serif;
}

button,input,textarea,select{font:inherit}
button{cursor:pointer}

.topbar{
    height:65px;
    background:white;
    border-bottom:1px solid var(--border);
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 4%;
    position:sticky;
    top:0;
    z-index:50;
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;
    color:var(--navy);
    text-decoration:none;
    font-family:Manrope,sans-serif;
    font-size:18px;
    font-weight:800;
}

.brand-mark{
    width:37px;
    height:37px;
    display:grid;
    place-items:center;
    border-radius:11px;
    color:var(--navy);
    background:linear-gradient(145deg,#f7e7bd,var(--gold));
}

.secure{
    padding:8px 12px;
    border-radius:30px;
    background:#f5f8f5;
    color:#728075;
    font-size:10px;
    font-weight:800;
}

.secure i{color:var(--green);margin-right:5px}

.page{
    width:min(1250px,94%);
    margin:23px auto 35px;
}

.back-link{
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-bottom:17px;
    color:var(--navy-light);
    text-decoration:none;
    font-size:12px;
    font-weight:800;
}

.back-link:hover{color:var(--gold)}

.heading{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:20px;
}

.eyebrow{
    color:var(--gold);
    font-size:9px;
    font-weight:800;
    letter-spacing:1.6px;
    margin-bottom:6px;
}

h1{
    margin:0;
    color:var(--navy);
    font-family:Manrope,sans-serif;
    font-size:clamp(24px,3vw,32px);
}

.subtitle{
    margin:6px 0 0;
    color:var(--muted);
    font-size:12px;
}

.debtor-chip{
    display:flex;
    align-items:center;
    gap:10px;
    background:white;
    border:1px solid var(--border);
    border-radius:13px;
    padding:10px 14px;
}

.avatar{
    width:39px;
    height:39px;
    display:grid;
    place-items:center;
    border-radius:11px;
    background:var(--gold-light);
    color:var(--gold);
}

.debtor-chip small{
    display:block;
    color:var(--muted);
    font-size:9px;
    font-weight:800;
}

.debtor-chip strong{
    display:block;
    color:var(--navy);
    font-size:12px;
    margin-top:3px;
}

.alert{
    padding:12px 15px;
    border-radius:11px;
    margin-bottom:13px;
    font-size:12px;
}

.alert-success{background:#eaf6ed;color:#23683a}
.alert-error{background:#fff0ef;color:#9e3535}
.alert ul{margin:7px 0 0;padding-left:20px}

.hero{
    display:flex;
    align-items:center;
    gap:14px;
    padding:17px 20px;
    margin-bottom:17px;
    color:white;
    border-radius:16px;
    background:linear-gradient(110deg,var(--dark),var(--navy-light));
    box-shadow:0 8px 20px rgba(18,36,58,.12);
}

.hero-icon{
    width:46px;
    height:46px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    border-radius:13px;
    background:rgba(255,255,255,.12);
    color:#f3d58e;
    font-size:19px;
}

.hero h2{font-size:15px;margin:0 0 4px}
.hero p{font-size:11px;color:#d7e0e9;margin:0;line-height:1.5}

.card{
    background:white;
    border:1px solid var(--border);
    border-radius:16px;
    padding:18px;
    margin-bottom:15px;
    box-shadow:var(--shadow);
}

.card-heading{
    display:flex;
    align-items:center;
    gap:11px;
    margin-bottom:14px;
}

.card-icon{
    width:38px;
    height:38px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    border-radius:11px;
    background:var(--gold-light);
    color:var(--navy);
}

.card-heading h3{
    color:var(--navy);
    font-size:13px;
    margin:0 0 3px;
}

.card-heading p{
    color:var(--muted);
    font-size:10px;
    margin:0;
}

/* TRANSACTION TYPE */

.type-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:12px;
}

.type-option{position:relative}

.type-option input{
    position:absolute;
    opacity:0;
}

.type-label{
    min-height:105px;
    display:flex;
    align-items:center;
    gap:13px;
    padding:15px;
    border:1.5px solid var(--border);
    border-radius:13px;
    cursor:pointer;
    transition:.2s;
}

.type-label:hover{
    border-color:var(--gold);
    transform:translateY(-2px);
}

.type-option input:checked + .type-label{
    border-color:var(--gold);
    background:#fffcf5;
    box-shadow:0 4px 14px rgba(196,154,69,.1);
}

.type-icon{
    width:44px;
    height:44px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    background:var(--gold-light);
    border-radius:12px;
    color:var(--navy);
    font-size:18px;
}

.type-label strong{
    display:block;
    color:var(--navy);
    font-size:12px;
    margin-bottom:5px;
}

.type-label small{
    display:block;
    color:var(--muted);
    font-size:10px;
    line-height:1.5;
}

.type-check{
    margin-left:auto;
    color:var(--gold);
    display:none;
}

.type-option input:checked + .type-label .type-check{display:block}

/* MAIN GRID */

.content-grid{
    display:grid;
    grid-template-columns:minmax(0,1fr) 310px;
    align-items:start;
    gap:17px;
}

.main-column{min-width:0}

.side-column{
    position:sticky;
    top:82px;
}

/* PRODUCT SEARCH */

.search-box,.input-box{
    display:flex;
    align-items:center;
    gap:10px;
    min-height:43px;
    padding:0 12px;
    background:#fafbfc;
    border:1px solid var(--border);
    border-radius:10px;
    color:var(--muted);
}

.search-box:focus-within,.input-box:focus-within{
    border-color:var(--gold);
    box-shadow:0 0 0 3px rgba(196,154,69,.1);
}

.search-box input,.input-box input{
    width:100%;
    min-width:0;
    border:0;
    outline:0;
    background:transparent;
    color:var(--text);
    font-size:12px;
}

.product-list{
    display:grid;
    gap:8px;
    max-height:365px;
    overflow-y:auto;
    margin-top:12px;
    padding-right:4px;
}

.product-list::-webkit-scrollbar{width:5px}
.product-list::-webkit-scrollbar-thumb{
    background:#d8dce2;
    border-radius:10px;
}

.product{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px;
    border:1px solid var(--border);
    border-radius:11px;
    background:white;
    transition:.2s;
}

.product:hover{border-color:#d9c18e}
.product.selected{background:#fffcf5;border-color:var(--gold)}

.product-icon{
    width:36px;
    height:36px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    border-radius:10px;
    background:#f2f4f7;
    color:var(--navy);
}

.product-info{flex:1;min-width:0}
.product-name{font-size:11px;font-weight:800;color:var(--navy)}
.product-meta{font-size:9px;color:var(--muted);margin-top:4px}

.stock{
    display:inline-block;
    padding:3px 6px;
    margin-left:4px;
    border-radius:15px;
    font-size:8px;
    font-weight:800;
}

.stock.good{background:#edf7ee;color:var(--green)}
.stock.low{background:#fff5dc;color:#96701e}
.stock.empty{background:#f0f0f0;color:#888}

.product-actions{
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:5px;
}

.mode-select{
    max-width:100px;
    padding:7px;
    border:1px solid var(--border);
    border-radius:8px;
    font-size:9px;
    background:white;
}

.add-btn,.qty-btn{
    border:0;
    border-radius:8px;
    font-weight:800;
}

.add-btn{
    padding:8px 11px;
    background:var(--navy);
    color:white;
    font-size:10px;
}

.add-btn:hover{background:var(--gold);color:var(--dark)}
.add-btn:disabled{background:#aaa;cursor:not-allowed}

.qty-control{
    display:flex;
    align-items:center;
    gap:7px;
    padding:3px;
    background:var(--cream);
    border-radius:25px;
}

.qty-btn{
    width:26px;
    height:26px;
    background:white;
    color:var(--navy);
}

.qty-value{
    min-width:15px;
    text-align:center;
    font-size:11px;
    font-weight:800;
}

.empty-products{
    text-align:center;
    color:var(--muted);
    padding:25px 10px;
    font-size:11px;
}

/* LOAN */

.loan-panel{display:none}
.loan-panel.active{display:block}

.loan-info{
    padding:12px;
    margin-bottom:14px;
    border-radius:10px;
    background:#fff9e9;
    color:#826526;
    font-size:10px;
    line-height:1.6;
}

.field-label{
    display:block;
    margin-bottom:7px;
    color:var(--navy);
    font-size:10px;
    font-weight:800;
}

.loan-amount{
    font-family:Manrope,sans-serif;
    font-size:23px!important;
    font-weight:800;
}

.input-box{min-height:55px}
.input-box .peso{font-size:21px;color:var(--gold);font-weight:800}

/* DESCRIPTION */

.description{
    width:100%;
    min-height:70px;
    resize:vertical;
    border:1px solid var(--border);
    border-radius:10px;
    background:#fafbfc;
    padding:11px;
    outline:none;
    font-size:11px;
}

.description:focus{border-color:var(--gold)}

/* SUMMARY */

.amount-card{
    padding:20px;
    color:white;
    border-radius:16px;
    background:linear-gradient(145deg,var(--navy),var(--dark));
    box-shadow:0 9px 23px rgba(18,36,58,.15);
}

.amount-eyebrow{
    color:#e5c77f;
    font-size:9px;
    font-weight:800;
    letter-spacing:1.4px;
}

.amount-title{
    margin-top:6px;
    font-size:13px;
    font-weight:700;
}

.total-amount{
    margin:13px 0;
    color:#f3d58e;
    font-family:Manrope,sans-serif;
    font-size:32px;
    font-weight:800;
    overflow-wrap:anywhere;
}

.amount-divider{
    height:1px;
    background:rgba(255,255,255,.15);
    margin:13px 0;
}

.total-row{
    display:flex;
    justify-content:space-between;
    gap:8px;
    color:#d4dce5;
    font-size:10px;
}

.total-row strong{color:#f3d58e}

.summary-info{
    margin-top:14px;
    padding:11px;
    background:rgba(255,255,255,.08);
    border-radius:9px;
    color:#dce5ed;
    font-size:10px;
    line-height:1.6;
}

.summary-info i{color:#f3d58e;margin-right:5px}

/* SAVE */

.save-card{
    margin-top:13px;
    padding:15px;
    background:#fffdf8;
    border:1px solid #eadfca;
    border-radius:14px;
}

.save-note{
    display:flex;
    gap:8px;
    margin-bottom:12px;
    color:#7c7d78;
    font-size:10px;
    line-height:1.6;
}

.save-note i{color:var(--gold);margin-top:2px}

.save-btn{
    width:100%;
    min-height:47px;
    border:0;
    border-radius:10px;
    background:linear-gradient(110deg,var(--navy),#263f5d);
    color:white;
    font-size:11px;
    font-weight:800;
    transition:.2s;
}

.save-btn:hover{
    background:var(--gold);
    color:var(--dark);
    transform:translateY(-1px);
}

.save-btn:disabled{opacity:.6;cursor:wait}

.cancel-link{
    display:block;
    margin-top:11px;
    color:var(--muted);
    text-align:center;
    text-decoration:none;
    font-size:10px;
    font-weight:700;
}

.cancel-link:hover{color:var(--red)}

.balance-card{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    padding:13px;
    margin-top:13px;
    background:white;
    border:1px solid var(--border);
    border-radius:12px;
}

.balance-card span{
    color:var(--muted);
    font-size:10px;
}

.balance-card strong{
    color:var(--navy);
    font-size:13px;
}

/* MODAL */

.modal-overlay{
    position:fixed;
    inset:0;
    z-index:100;
    display:none;
    align-items:center;
    justify-content:center;
    padding:18px;
    background:rgba(10,25,47,.72);
}

.modal-overlay.show{display:flex}

.modal{
    width:min(420px,100%);
    padding:24px;
    background:white;
    border-radius:18px;
}

.modal-icon{
    width:55px;
    height:55px;
    display:grid;
    place-items:center;
    margin:0 auto 13px;
    border-radius:15px;
    background:#fff3cc;
    color:#a77a1e;
    font-size:22px;
}

.modal h2{
    margin:0;
    color:var(--navy);
    text-align:center;
    font-size:19px;
}

.modal p{
    color:var(--muted);
    font-size:11px;
    line-height:1.6;
    text-align:center;
}

.modal-row{
    display:flex;
    justify-content:space-between;
    padding:11px;
    border-bottom:1px solid var(--border);
    font-size:11px;
}

.modal-row strong{color:var(--navy)}

.modal-close{
    width:100%;
    padding:12px;
    margin-top:14px;
    border:0;
    border-radius:10px;
    background:var(--navy);
    color:white;
    font-weight:800;
}

.footer{
    display:flex;
    justify-content:space-between;
    gap:10px;
    margin-top:22px;
    padding-top:14px;
    border-top:1px solid #e3e2db;
    color:#969b9e;
    font-size:9px;
}

/* RESPONSIVE */

@media(max-width:850px){
    .content-grid{grid-template-columns:minmax(0,1fr) 270px}
}

@media(max-width:700px){
    .page{width:94%;margin-top:17px}
    .heading{align-items:flex-start;flex-direction:column}
    .debtor-chip{width:100%}
    .content-grid{grid-template-columns:1fr}
    .side-column{position:static}
    .product-list{max-height:330px}
    .type-label{min-height:95px}
}

@media(max-width:480px){
    .topbar{padding:0 3%;height:59px}
    .brand{font-size:15px}
    .secure{font-size:8px;padding:7px}
    .hero{padding:14px}
    .hero h2{font-size:13px}
    .hero p{font-size:10px}
    .card{padding:13px}
    .type-grid{grid-template-columns:1fr}
    .type-label{min-height:85px;padding:12px}
    .product{flex-wrap:wrap}
    .product-actions{width:100%;justify-content:flex-end}
    .footer{flex-direction:column}
}
</style>
</head>

<body>

<header class="topbar">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-mark"><i class="fa-solid fa-chart-simple"></i></span>
        <span>Track<span style="color:var(--gold)">&</span>Tally</span>
    </a>

    <div class="secure">
        <i class="fa-solid fa-circle-check"></i>
        SECURE TRANSACTION
    </div>
</header>

<main class="page">

<a href="{{ route('debtors.show', $debtorRecord->id) }}" class="back-link">
    <i class="fa-solid fa-arrow-left"></i>
    Back to debtor details
</a>

<div class="heading">
    <div>
        <div class="eyebrow">DEBTOR MANAGEMENT / NEW TRANSACTION</div>
        <h1>Add Credit</h1>
        <p class="subtitle">Record a product purchase or money borrowed by the customer.</p>
    </div>

    <div class="debtor-chip">
        <div class="avatar"><i class="fa-solid fa-user"></i></div>
        <div>
            <small>CREDIT ACCOUNT FOR</small>
            <strong>{{ $debtorRecord->full_name }}</strong>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fa-solid fa-circle-check"></i>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-error">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="alert alert-error">
    <strong>Please check the following:</strong>
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<section class="hero">
    <div class="hero-icon"><i class="fa-solid fa-receipt"></i></div>
    <div>
        <h2>New Credit Transaction</h2>
        <p>Choose Credit Purchase for products or Cash Loan for money borrowed. Both increase the outstanding balance.</p>
    </div>
</section>

<form id="creditForm"
      method="POST"
      action="{{ route('debtors.credit.store', $debtorRecord->id) }}">
    @csrf

    <input type="hidden"
           name="transaction_type"
           id="transactionType"
           value="credit_purchase">

    <!-- TRANSACTION TYPE -->

    <section class="card">
        <div class="card-heading">
            <div class="card-icon"><i class="fa-solid fa-list-check"></i></div>
            <div>
                <h3>Transaction Type</h3>
                <p>Select the kind of credit to record</p>
            </div>
        </div>

        <div class="type-grid">

            <div class="type-option">
                <input type="radio" name="type_choice"
                       id="typeProduct" value="credit_purchase" checked>

                <label class="type-label" for="typeProduct">
                    <span class="type-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                    <span>
                        <strong>Credit Purchase</strong>
                        <small>Select inventory products and automatically calculate the total.</small>
                    </span>
                    <i class="fa-solid fa-circle-check type-check"></i>
                </label>
            </div>

            <div class="type-option">
                <input type="radio" name="type_choice"
                       id="typeLoan" value="cash_loan">

                <label class="type-label" for="typeLoan">
                    <span class="type-icon"><i class="fa-solid fa-money-bill-transfer"></i></span>
                    <span>
                        <strong>Cash Loan</strong>
                        <small>Enter the money borrowed by the customer. No products required.</small>
                    </span>
                    <i class="fa-solid fa-circle-check type-check"></i>
                </label>
            </div>

        </div>
    </section>

    <div class="content-grid">

        <div class="main-column">

            <!-- PRODUCTS -->

            <section class="card" id="productPanel">
                <div class="card-heading">
                    <div class="card-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                    <div>
                        <h3>Select Products</h3>
                        <p>Choose inventory items for this credit purchase</p>
                    </div>
                    <span id="selectedCount"
                          style="margin-left:auto;font-size:10px;font-weight:800;color:var(--navy)">
                        0 selected
                    </span>
                </div>

                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="productSearch"
                           placeholder="Search products by name...">
                </div>

                <div class="product-list" id="productList">

                    @forelse($products as $product)

                        @php
                            $stock = (float) $product->stock_quantity;

                            $itemAvailable =
                                (float) ($product->item_price ?? 0) > 0
                                && (float) ($product->measurement_value ?? 0) > 0;
                        @endphp

                        <div class="product"
                             data-id="{{ $product->id }}"
                             data-name="{{ strtolower($product->name) }}"
                             data-stock="{{ $stock }}"
                             data-package-price="{{ $product->unit_price }}"
                             data-item-price="{{ $product->item_price ?? 0 }}"
                             data-measurement="{{ max(1, (int)($product->measurement_value ?? 1)) }}"
                             data-item-available="{{ $itemAvailable ? '1' : '0' }}">

                            <div class="product-icon"><i class="fa-solid fa-cube"></i></div>

                            <div class="product-info">
                                <div class="product-name">{{ $product->name }}</div>
                                <div class="product-meta">
                                    ₱{{ number_format((float)$product->unit_price,2) }} / package

                                    @if($stock <= 0)
                                        <span class="stock empty">No stock</span>
                                    @elseif($stock <= 5)
                                        <span class="stock low">{{ number_format($stock,2) }} left</span>
                                    @else
                                        <span class="stock good">{{ number_format($stock,2) }} in stock</span>
                                    @endif
                                </div>
                            </div>

                            <div class="product-actions">
                                @if($itemAvailable)
                                    <select class="mode-select">
                                        <option value="package">Package</option>
                                        <option value="item">Single item</option>
                                    </select>
                                @endif

                                <button type="button"
                                        class="add-btn"
                                        onclick="addProduct(this)"
                                        {{ $stock <= 0 ? 'disabled' : '' }}>
                                    <i class="fa-solid fa-plus"></i> Add
                                </button>
                            </div>
                        </div>

                    @empty
                        <div class="empty-products">
                            <i class="fa-solid fa-box-open"></i>
                            <p>No inventory products available.</p>
                        </div>
                    @endforelse

                </div>
            </section>

            <!-- CASH LOAN -->

            <section class="card loan-panel" id="loanPanel">
                <div class="card-heading">
                    <div class="card-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                    <div>
                        <h3>Cash Loan Details</h3>
                        <p>Enter the amount of money borrowed</p>
                    </div>
                </div>

                <div class="loan-info">
                    <i class="fa-solid fa-circle-info"></i>
                    Enter the actual amount of money given to the customer.
                    This amount will be added to the customer's outstanding debt.
                </div>

                <label class="field-label" for="loanAmount">
                    AMOUNT BORROWED (PHP)
                </label>

                <div class="input-box">
                    <span class="peso">₱</span>
                    <input type="number"
                           id="loanAmount"
                           name="amount"
                           class="loan-amount"
                           min="0.01"
                           step="0.01"
                           placeholder="0.00"
                           disabled>
                </div>
            </section>

            <!-- DESCRIPTION -->

            <section class="card">
                <div class="card-heading">
                    <div class="card-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div>
                        <h3>Description</h3>
                        <p>Add details about this transaction</p>
                    </div>
                </div>

                <label class="field-label" for="description">TRANSACTION DESCRIPTION</label>

                <textarea class="description"
                          id="description"
                          name="description"
                          maxlength="1000"
                          placeholder="Example: Grocery purchase, emergency loan, or other details...">{{ old('description') }}</textarea>
            </section>

        </div>

        <!-- STICKY SUMMARY -->

        <aside class="side-column">

            <section class="amount-card">
                <div class="amount-eyebrow" id="amountCaption">CREDIT PURCHASE</div>
                <div class="amount-title" id="amountTitle">Total Credit Amount</div>

                <div class="total-amount" id="totalAmount">₱0.00</div>

                <div class="amount-divider"></div>

                <div class="total-row">
                    <span id="totalDescription">Selected product total</span>
                    <strong id="totalCount">0 items</strong>
                </div>

                <div class="summary-info">
                    <i class="fa-solid fa-circle-info"></i>
                    This transaction will increase the customer's outstanding balance.
                </div>
            </section>

            <div class="balance-card">
                <span><i class="fa-solid fa-wallet"></i> Current Balance</span>
                <strong>₱{{ number_format((float)$currentBalance,2) }}</strong>
            </div>

            <div class="balance-card">
                <span><i class="fa-solid fa-shield-halved"></i> Credit Limit</span>
                <strong>
                    @if((float)($debtorRecord->credit_limit ?? 0) > 0)
                        ₱{{ number_format((float)$debtorRecord->credit_limit,2) }}
                    @else
                        No limit
                    @endif
                </strong>
            </div>

            <div id="hiddenItems"></div>

            <section class="save-card">
                <div class="save-note">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>No payment is collected here. This only records additional credit or borrowed money.</span>
                </div>

                <button type="submit" class="save-btn" id="saveButton">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span id="saveButtonText">Add Credit Purchase</span>
                </button>

                <a href="{{ route('debtors.show', $debtorRecord->id) }}"
                   class="cancel-link">
                    Cancel and go back
                </a>
            </section>

        </aside>

    </div>
</form>

<footer class="footer">
    <div><strong>Track&Tally</strong> | Store Management System</div>
    <div><i class="fa-solid fa-lock"></i> Secure transaction recording</div>
</footer>

</main>

<!-- CREDIT LIMIT MODAL -->

<div class="modal-overlay" id="creditModal">
    <div class="modal">
        <div class="modal-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <h2>Credit Limit Exceeded</h2>
        <p>This transaction would exceed the customer's allowed credit limit.</p>

        <div class="modal-row">
            <span>Credit limit</span>
            <strong id="modalLimit">₱0.00</strong>
        </div>

        <div class="modal-row">
            <span>Current balance</span>
            <strong id="modalBalance">₱0.00</strong>
        </div>

        <div class="modal-row">
            <span>New transaction</span>
            <strong id="modalRequested">₱0.00</strong>
        </div>

        <button type="button" class="modal-close" onclick="closeCreditModal()">
            Okay, Got It
        </button>
    </div>
</div>

<script>
const creditLimit = Number(@json((float)($debtorRecord->credit_limit ?? 0)));
const currentBalance = Number(@json((float)$currentBalance));

const products = [...document.querySelectorAll('.product')];
const cart = {};

const form = document.getElementById('creditForm');
const loanAmount = document.getElementById('loanAmount');
const productPanel = document.getElementById('productPanel');
const loanPanel = document.getElementById('loanPanel');
const transactionType = document.getElementById('transactionType');

const money = value => new Intl.NumberFormat('en-PH', {
    style:'currency',
    currency:'PHP'
}).format(Number(value) || 0);

function getType(){
    return document.querySelector('input[name="type_choice"]:checked').value;
}

function getPrice(element,mode){
    return mode === 'item'
        ? Number(element.dataset.itemPrice || 0)
        : Number(element.dataset.packagePrice || 0);
}

function getStockPerSale(element,mode){
    return mode === 'item'
        ? 1
        : Math.max(1,Number(element.dataset.measurement || 1));
}

function getCartTotal(){
    return Object.values(cart).reduce((sum,item)=>{
        return sum + item.quantity * getPrice(item.element,item.mode);
    },0);
}

function getCartCount(){
    return Object.values(cart).reduce((sum,item)=>{
        return sum + item.quantity;
    },0);
}

function getTotal(){
    return getType() === 'cash_loan'
        ? Number(loanAmount.value || 0)
        : getCartTotal();
}

function updateTotals(){
    const type = getType();
    const total = getTotal();

    document.getElementById('amountCaption').textContent =
        type === 'cash_loan' ? 'CASH LOAN' : 'CREDIT PURCHASE';

    document.getElementById('amountTitle').textContent =
        type === 'cash_loan' ? 'Total Loan Amount' : 'Total Credit Amount';

    document.getElementById('totalAmount').textContent = money(total);

    document.getElementById('totalDescription').textContent =
        type === 'cash_loan'
            ? 'Money borrowed by customer'
            : 'Selected product total';

    document.getElementById('totalCount').textContent =
        type === 'cash_loan'
            ? 'Cash loan'
            : getCartCount() + ' items';

    document.getElementById('selectedCount').textContent =
        getCartCount() + ' selected';

    document.getElementById('saveButtonText').textContent =
        type === 'cash_loan'
            ? 'Record Cash Loan'
            : 'Add Credit Purchase';

    renderHiddenInputs();
}

function switchType(type){
    transactionType.value = type;

    const isLoan = type === 'cash_loan';

    productPanel.style.display = isLoan ? 'none' : 'block';
    loanPanel.classList.toggle('active',isLoan);

    loanAmount.disabled = !isLoan;

    updateTotals();
}

document.querySelectorAll('input[name="type_choice"]').forEach(input=>{
    input.addEventListener('change',function(){
        switchType(this.value);
    });
});

function renderHiddenInputs(){
    const container = document.getElementById('hiddenItems');
    container.innerHTML = '';

    if(getType() !== 'credit_purchase') return;

    Object.values(cart).forEach((item,index)=>{
        const fields = {
            [`items[${index}][product_id]`]:item.id,
            [`items[${index}][quantity]`]:item.quantity,
            [`items[${index}][sale_mode]`]:item.mode
        };

        Object.entries(fields).forEach(([name,value])=>{
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            container.appendChild(input);
        });
    });
}

function checkCreditLimit(amount){
    if(creditLimit > 0 && currentBalance + amount > creditLimit){
        document.getElementById('modalLimit').textContent = money(creditLimit);
        document.getElementById('modalBalance').textContent = money(currentBalance);
        document.getElementById('modalRequested').textContent = money(amount);
        document.getElementById('creditModal').classList.add('show');
        return false;
    }

    return true;
}

function closeCreditModal(){
    document.getElementById('creditModal').classList.remove('show');
}

function addProduct(button){
    const element = button.closest('.product');
    const id = element.dataset.id;

    const selector = element.querySelector('.mode-select');
    const mode = selector ? selector.value : 'package';

    const existing = cart[id];
    const nextQuantity = (existing?.quantity || 0) + 1;

    if(existing && existing.mode !== mode){
        alert('Remove this product first before changing its selling mode.');
        return;
    }

    const stockNeeded = nextQuantity * getStockPerSale(element,mode);

    if(stockNeeded > Number(element.dataset.stock)){
        alert('Not enough stock available for this product.');
        return;
    }

    const requestedTotal = getCartTotal() + getPrice(element,mode);

    if(!checkCreditLimit(requestedTotal)) return;

    cart[id] = {
        id:id,
        element:element,
        quantity:nextQuantity,
        mode:mode
    };

    renderProduct(element);
    updateTotals();
}

function changeQuantity(id,change){
    const item = cart[id];
    if(!item) return;

    const nextQuantity = item.quantity + change;

    if(nextQuantity <= 0){
        delete cart[id];
        renderProduct(item.element);
        updateTotals();
        return;
    }

    const stockNeeded =
        nextQuantity * getStockPerSale(item.element,item.mode);

    if(stockNeeded > Number(item.element.dataset.stock)){
        alert('Not enough stock available.');
        return;
    }

    const proposedTotal =
        getCartTotal() + change * getPrice(item.element,item.mode);

    if(!checkCreditLimit(proposedTotal)) return;

    item.quantity = nextQuantity;

    renderProduct(item.element);
    updateTotals();
}

function renderProduct(element){
    const id = element.dataset.id;
    const item = cart[id];
    const actions = element.querySelector('.product-actions');

    element.classList.toggle('selected',Boolean(item));

    if(item){
        actions.innerHTML = `
            <div class="qty-control">
                <button type="button" class="qty-btn"
                    onclick="changeQuantity('${id}',-1)">
                    <i class="fa-solid fa-minus"></i>
                </button>
                <span class="qty-value">${item.quantity}</span>
                <button type="button" class="qty-btn"
                    onclick="changeQuantity('${id}',1)">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>
        `;
    }else{
        const canChooseItem = element.dataset.itemAvailable === '1';

        actions.innerHTML = `
            ${canChooseItem ? `
                <select class="mode-select">
                    <option value="package">Package</option>
                    <option value="item">Single item</option>
                </select>
            ` : ''}
            <button type="button" class="add-btn" onclick="addProduct(this)">
                <i class="fa-solid fa-plus"></i> Add
            </button>
        `;
    }
}

// PRODUCT SEARCH

document.getElementById('productSearch').addEventListener('input',function(){
    const search = this.value.toLowerCase().trim();

    products.forEach(product=>{
        product.style.display =
            product.dataset.name.includes(search) ? 'flex' : 'none';
    });
});

// CASH LOAN INPUT

loanAmount.addEventListener('input',function(){
    updateTotals();
});

// MODAL

document.getElementById('creditModal').addEventListener('click',function(event){
    if(event.target === this) closeCreditModal();
});

document.addEventListener('keydown',function(event){
    if(event.key === 'Escape') closeCreditModal();
});

// FORM SUBMISSION

form.addEventListener('submit',function(event){
    const type = getType();
    const amount = getTotal();

    transactionType.value = type;

    if(!Number.isFinite(amount) || amount <= 0){
        event.preventDefault();

        alert(type === 'cash_loan'
            ? 'Please enter a Cash Loan amount greater than zero.'
            : 'Please select at least one product.');

        return;
    }

    if(type === 'credit_purchase' && getCartCount() === 0){
        event.preventDefault();
        alert('Please select products first.');
        return;
    }

    if(!checkCreditLimit(amount)){
        event.preventDefault();
        return;
    }

    const button = document.getElementById('saveButton');
    button.disabled = true;
    button.innerHTML =
        '<i class="fa-solid fa-spinner fa-spin"></i> Saving transaction...';
});

// INITIALIZE

switchType('credit_purchase');
updateTotals();
</script>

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
