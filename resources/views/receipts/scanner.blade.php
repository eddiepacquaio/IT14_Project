
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Receipt Scanner | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #19365e;
            --dark: #102947;
            --gold: #d9a928;
            --cream: #f8f7f2;
            --white: #ffffff;
            --muted: #8491a5;
            --border: #e5eaf1;
            --danger: #dc3545;
            --success: #198754;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--navy);
            min-height: 100vh;
        }

        button,
        input,
        select {
            font-family: inherit;
        }

        .page {
            width: min(1450px, 95%);
            margin: 32px auto;
            padding-bottom: 50px;
        }

        /* HEADER */

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            font-weight: 800;
        }

        .page-header p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 7px;
        }

        .back-button {
            padding: 12px 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            text-decoration: none;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
        }

        /* ALERTS */

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-success {
            background: #d1e7dd;
            color: #146c43;
        }

        .alert-danger {
            background: #f8d7da;
            color: #842029;
        }

        /* SCANNER PANEL */

        .scanner-panel,
        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
            margin-bottom: 24px;
            box-shadow: 0 8px 25px rgba(25, 54, 94, .04);
        }

        .scanner-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .scanner-tag {
            color: #bd9021;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .scanner-heading h2 {
            font-size: 26px;
            font-weight: 800;
            margin-top: 8px;
        }

        .scanner-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .scanner-heading-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff6df;
            color: var(--gold);
            font-size: 25px;
            border-radius: 17px;
        }

        .scanner-options {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 20px;
        }

        .scanner-card {
            background: #fbfcfe;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            min-width: 0;
        }

        .scanner-card-header {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 20px;
        }

        .scanner-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--navy);
            color: white;
            font-size: 18px;
        }

        .upload-icon {
            background: #fff1cf;
            color: #bd9021;
        }

        .scanner-card-header h3 {
            font-size: 15px;
            font-weight: 800;
        }

        .scanner-card-header p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        /* CAMERA */

        .camera-container {
            width: 100%;
            min-height: 280px;
            background: #101c2d;
            border-radius: 13px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #cameraVideo {
            width: 100%;
            min-height: 280px;
            max-height: 430px;
            object-fit: contain;
            background: #101c2d;
        }

        #capturedPreview {
            width: 100%;
            max-height: 430px;
            object-fit: contain;
            background: #101c2d;
        }

        .camera-placeholder {
            text-align: center;
            color: white;
            padding: 30px;
        }

        .camera-placeholder i {
            color: var(--gold);
            font-size: 42px;
            margin-bottom: 16px;
        }

        .camera-placeholder h4 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .camera-placeholder p {
            font-size: 11px;
            color: #aebbd0;
        }

        .camera-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 16px;
        }

        .camera-button,
        .capture-button,
        .retake-button {
            flex: 1;
            min-width: 120px;
            padding: 12px;
            border: none;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .camera-button {
            background: var(--navy);
            color: white;
        }

        .capture-button {
            background: var(--gold);
            color: var(--navy);
        }

        .retake-button {
            background: #edf1f6;
            color: var(--navy);
        }

        .camera-button:disabled,
        .capture-button:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .camera-tip {
            color: var(--muted);
            font-size: 11px;
            margin-top: 15px;
            line-height: 1.6;
        }

        .camera-tip i {
            color: var(--gold);
        }

        /* UPLOAD */

        .upload-drop-area {
            min-height: 280px;
            border: 2px dashed #d5deea;
            border-radius: 13px;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
            text-align: center;
        }

        .upload-file-icon {
            color: var(--gold);
            font-size: 42px;
            margin-bottom: 17px;
        }

        .upload-drop-area h4 {
            font-size: 14px;
            font-weight: 800;
        }

        .upload-drop-area p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 7px;
            margin-bottom: 18px;
        }

        .receipt-file-input {
            display: none;
        }

        .choose-file-button {
            background: #fff6df;
            border: 1px solid #f0dfb1;
            color: #9c7419;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .selected-file {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 15px;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        /* SUBMIT */

        .scan-submit-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
        }

        .scan-information {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 11px;
        }

        .scan-information i {
            color: var(--gold);
            font-size: 17px;
        }

        .scan-submit-button,
        .primary-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px 21px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .scan-submit-button:hover,
        .primary-button:hover {
            background: var(--dark);
        }

        /* PRODUCT TABLE */

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 17px;
            font-weight: 800;
        }

        .section-title i {
            color: var(--gold);
        }

        .section-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
            margin: 12px 0 22px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 13px;
        }

        .product-table {
            width: 100%;
            min-width: 1350px;
            border-collapse: collapse;
        }

        .product-table thead {
            background: #f4f6f9;
        }

        .product-table th {
            padding: 15px 12px;
            color: #64748b;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            text-align: left;
            white-space: nowrap;
        }

        .product-table td {
            padding: 12px;
            border-top: 1px solid var(--border);
        }

        .table-input,
        .table-select {
            width: 100%;
            min-width: 100px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0 10px;
            color: var(--navy);
            background: white;
            font-size: 11px;
            outline: none;
        }

        .table-input:focus,
        .table-select:focus {
            border-color: var(--gold);
        }

        .name-input {
            min-width: 180px;
        }

        .category-input {
            min-width: 130px;
        }

        .delete-button {
            width: 37px;
            height: 37px;
            border: 1px solid #ffd5d5;
            border-radius: 9px;
            background: #fff1f1;
            color: var(--danger);
            cursor: pointer;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .add-row-button {
            background: #fffaf0;
            border: 1px solid #f0dca6;
            color: #9b7415;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .detected-count {
            color: var(--muted);
            font-size: 12px;
        }

        .count-number {
            display: inline-block;
            background: #f0f3f8;
            color: var(--navy);
            padding: 8px 13px;
            border-radius: 9px;
            font-weight: 800;
        }

        .table-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .secondary-button {
            text-decoration: none;
            background: white;
            color: var(--navy);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 13px 18px;
            font-size: 12px;
            font-weight: 800;
        }

        /* OCR TEXT */

        .ocr-box {
            margin-top: 22px;
        }

        .ocr-box summary {
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .ocr-box pre {
            white-space: pre-wrap;
            word-break: break-word;
            background: #f5f7fa;
            padding: 15px;
            border-radius: 9px;
            margin-top: 12px;
            font-size: 11px;
            line-height: 1.6;
        }

        .empty-message {
            padding: 35px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {
            .scanner-options {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .page {
                width: 94%;
                margin-top: 20px;
            }

            .scanner-panel,
            .panel {
                padding: 18px;
            }

            .scanner-heading h2 {
                font-size: 22px;
            }

            .camera-container,
            #cameraVideo {
                min-height: 220px;
            }

            .scan-submit-area {
                flex-direction: column;
                align-items: stretch;
            }

            .scan-submit-button {
                width: 100%;
            }

            .table-actions {
                flex-direction: column;
            }

            .table-actions a,
            .table-actions button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <!-- PAGE HEADER -->

    <div class="page-header">

        <div>
            <h1>
                <i class="fas fa-receipt"></i>
                Receipt Scanner
            </h1>

            <p>
                Scan receipts and automatically add products to your inventory.
            </p>
        </div>

        <a href="{{ route('inventory.index') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Back to Inventory
        </a>

    </div>

    <!-- SUCCESS MESSAGE -->

    @if(session('success'))

        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>

    @endif

    <!-- ERROR MESSAGE -->

    @if(session('error'))

        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>

    @endif

    <!-- VALIDATION ERRORS -->

    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Please check the following:</strong>

            <ul style="margin:10px 0 0 20px;">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- RECEIPT SCANNER -->

    <section class="scanner-panel">

        <div class="scanner-heading">

            <div>

                <span class="scanner-tag">
                    TRACK&TALLY INVENTORY
                </span>

                <h2>Scan Your Receipt</h2>

                <p>
                    Use your camera or upload a receipt image to detect product information.
                </p>

            </div>

            <div class="scanner-heading-icon">
                <i class="fas fa-receipt"></i>
            </div>

        </div>

        <div class="scanner-options">

            <!-- CAMERA CARD -->

            <div class="scanner-card">

                <div class="scanner-card-header">

                    <div class="scanner-icon">
                        <i class="fas fa-camera"></i>
                    </div>

                    <div>
                        <h3>Camera Scanner</h3>
                        <p>Take a picture of your receipt.</p>
                    </div>

                </div>

                <div class="camera-container">

                    <video
                        id="cameraVideo"
                        autoplay
                        playsinline
                        muted
                        style="display:none;">
                    </video>

                    <div class="camera-placeholder" id="cameraPlaceholder">

                        <i class="fas fa-camera"></i>

                        <h4>Camera Ready</h4>

                        <p>Click Open Camera to start scanning.</p>

                    </div>

                    <canvas id="cameraCanvas" style="display:none;"></canvas>

                    <img
                        id="capturedPreview"
                        alt="Captured receipt preview"
                        style="display:none;"
                    >

                </div>

                <div class="camera-buttons">

                    <button
                        type="button"
                        class="camera-button"
                        id="startCameraBtn">

                        <i class="fas fa-video"></i>
                        Open Camera

                    </button>

                    <button
                        type="button"
                        class="capture-button"
                        id="captureBtn"
                        disabled>

                        <i class="fas fa-camera"></i>
                        Capture

                    </button>

                    <button
                        type="button"
                        class="retake-button"
                        id="retakeBtn"
                        style="display:none;">

                        <i class="fas fa-redo"></i>
                        Retake

                    </button>

                </div>

                <p class="camera-tip">

                    <i class="fas fa-lightbulb"></i>

                    Place the receipt inside the camera view and make sure the text is clear.

                </p>

            </div>

            <!-- UPLOAD CARD -->

            <div class="scanner-card">

                <div class="scanner-card-header">

                    <div class="scanner-icon upload-icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>

                    <div>
                        <h3>Upload Receipt</h3>
                        <p>Choose an existing receipt image.</p>
                    </div>

                </div>

                <div class="upload-drop-area">

                    <i class="fas fa-file-image upload-file-icon"></i>

                    <h4>Choose Receipt Image</h4>

                    <p>JPG, JPEG, PNG or WEBP</p>

                    <label for="receiptInput" class="choose-file-button">

                        <i class="fas fa-folder-open"></i>
                        Browse Files

                    </label>

                    <span id="fileName" class="selected-file">
                        No file selected
                    </span>

                </div>

            </div>

        </div>

        <!-- SCAN FORM -->

        <form
            action="{{ route('receipt.scan') }}"
            method="POST"
            enctype="multipart/form-data"
            id="receiptScanForm">

            @csrf

            <input
                type="file"
                name="receipt"
                id="receiptInput"
                class="receipt-file-input"
                accept="image/jpeg,image/png,image/webp"
                required
            >

            <div class="scan-submit-area">

                <div class="scan-information">

                    <i class="fas fa-shield-alt"></i>

                    <span>
                        Review your detected products before importing them into inventory.
                    </span>

                </div>

                <button
                    type="submit"
                    class="scan-submit-button"
                    id="scanSubmitBtn">

                    <i class="fas fa-wand-magic-sparkles"></i>
                    Scan Receipt Now

                </button>

            </div>

        </form>

    </section>

    <!-- DETECTED PRODUCTS -->

    @if(count($products ?? []) > 0)

        <section class="panel">

            <h2 class="section-title">

                <i class="fas fa-boxes-stacked"></i>

                Review Detected Products

            </h2>

            <p class="section-description">

                Check the product information detected by OCR. You can edit, add,
                or remove products before importing them.

            </p>

            <form
                action="{{ route('receipt.import') }}"
                method="POST"
                id="importForm">

                @csrf

                <div class="table-wrapper">

                    <table class="product-table">

                        <thead>

                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Measurement</th>
                                <th>Unit</th>
                                <th>Selling Price</th>
                                <th>Package Price</th>
                                <th>Quantity</th>
                                <th>Low Stock Alert</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody id="productTableBody">

                            @foreach($products as $index => $product)

                                <tr class="product-row">

                                    <td>

                                        <input
                                            type="text"
                                            name="products[{{ $index }}][name]"
                                            class="table-input name-input"
                                            value="{{ old("products.$index.name", $product['name'] ?? '') }}"
                                            maxlength="255"
                                            required
                                        >

                                    </td>

                                    <td>

                                        <input
                                            type="text"
                                            name="products[{{ $index }}][category]"
                                            class="table-input category-input"
                                            value="{{ old("products.$index.category", $product['category'] ?? 'Uncategorized') }}"
                                        >

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            name="products[{{ $index }}][measurement_value]"
                                            class="table-input"
                                            value="{{ old("products.$index.measurement_value", $product['measurement_value'] ?? '') }}"
                                            min="0"
                                            step="any"
                                            placeholder="Value"
                                        >

                                    </td>

                                    <td>

                                        @php
                                            $selectedUnit = old(
                                                "products.$index.unit",
                                                $product['unit'] ?? 'Piece'
                                            );
                                        @endphp

                                        <select
                                            name="products[{{ $index }}][unit]"
                                            class="table-select"
                                            required
                                        >

                                            @foreach([
                                                'Piece',
                                                'Kilogram (kg)',
                                                'Gram (g)',
                                                'Liter (L)',
                                                'Milliliter (ml)',
                                                'Pack',
                                                'Box',
                                                'Bottle'
                                            ] as $unit)

                                                <option
                                                    value="{{ $unit }}"
                                                    {{ $selectedUnit === $unit ? 'selected' : '' }}
                                                >
                                                    {{ $unit }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            name="products[{{ $index }}][selling_price]"
                                            class="table-input"
                                            value="{{ old("products.$index.selling_price", $product['selling_price'] ?? $product['price'] ?? '') }}"
                                            min="0"
                                            step="0.01"
                                            required
                                        >

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            name="products[{{ $index }}][package_price]"
                                            class="table-input"
                                            value="{{ old("products.$index.package_price", $product['package_price'] ?? '') }}"
                                            min="0"
                                            step="0.01"
                                            placeholder="Optional"
                                        >

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            name="products[{{ $index }}][quantity]"
                                            class="table-input"
                                            value="{{ old("products.$index.quantity", $product['quantity'] ?? 1) }}"
                                            min="0"
                                            step="any"
                                            required
                                        >

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            name="products[{{ $index }}][low_stock_threshold]"
                                            class="table-input"
                                            value="{{ old("products.$index.low_stock_threshold", $product['low_stock_threshold'] ?? 5) }}"
                                            min="0"
                                            step="1"
                                            required
                                        >

                                    </td>

                                    <td>

                                        <button
                                            type="button"
                                            class="delete-button"
                                            onclick="removeProductRow(this)"
                                            title="Remove product"
                                        >

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <!-- TABLE FOOTER -->

                <div class="table-footer">

                    <button
                        type="button"
                        class="add-row-button"
                        onclick="addProductRow()"
                    >

                        <i class="fas fa-plus"></i>
                        Add Product

                    </button>

                    <div class="detected-count">

                        Detected Products

                        <span class="count-number" id="productCount">
                            {{ count($products) }}
                        </span>

                    </div>

                </div>

                <!-- ACTIONS -->

                <div class="table-actions">

                    <a
                        href="{{ route('inventory.index') }}"
                        class="secondary-button"
                    >

                        <i class="fas fa-times"></i>
                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="primary-button"
                        id="importButton"
                    >

                        <i class="fas fa-file-import"></i>
                        Import Products to Inventory

                    </button>

                </div>

            </form>

            <!-- OCR TEXT -->

            @if(!empty($ocrText))

                <details class="ocr-box">

                    <summary>
                        <i class="fas fa-file-alt"></i>
                        View Original OCR Text
                    </summary>

                    <pre>{{ $ocrText }}</pre>

                </details>

            @endif

        </section>

    @else

        <section class="panel">

            <h2 class="section-title">
                <i class="fas fa-boxes-stacked"></i>
                Review Detected Products
            </h2>

            <div class="empty-message">

                <i
                    class="fas fa-receipt"
                    style="font-size:38px;color:#d9a928;margin-bottom:15px;"
                ></i>

                <p>No scanned products yet.</p>

                <p style="margin-top:8px;">
                    Capture or upload a receipt image to detect products.
                </p>

            </div>

            @if(!empty($ocrText))

                <details class="ocr-box">

                    <summary>
                        View Original OCR Text
                    </summary>

                    <pre>{{ $ocrText }}</pre>

                </details>

            @endif

        </section>

    @endif

</div>

<script>
    // =====================================
    // CAMERA VARIABLES
    // =====================================

    let cameraStream = null;

    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('cameraCanvas');
    const preview = document.getElementById('capturedPreview');

    const placeholder = document.getElementById('cameraPlaceholder');

    const receiptInput = document.getElementById('receiptInput');

    const startCameraBtn = document.getElementById('startCameraBtn');
    const captureBtn = document.getElementById('captureBtn');
    const retakeBtn = document.getElementById('retakeBtn');

    const scanForm = document.getElementById('receiptScanForm');

    let previewUrl = null;


    // =====================================
    // OPEN CAMERA
    // =====================================

    async function startCamera() {

        if (
            !navigator.mediaDevices ||
            !navigator.mediaDevices.getUserMedia
        ) {

            alert(
                'Camera is not supported. Please use HTTPS, localhost, or upload an image.'
            );

            return;
        }

        try {

            stopCamera();

            cameraStream = await navigator.mediaDevices.getUserMedia({

                video: {
                    facingMode: {
                        ideal: 'environment'
                    },

                    width: {
                        ideal: 1920
                    },

                    height: {
                        ideal: 1080
                    }
                },

                audio: false

            });

            video.srcObject = cameraStream;

            await video.play();

            video.style.display = 'block';

            preview.style.display = 'none';

            placeholder.style.display = 'none';

            captureBtn.disabled = false;

            startCameraBtn.innerHTML =
                '<i class="fas fa-video"></i> Restart Camera';

            retakeBtn.style.display = 'none';

        } catch (error) {

            console.error(error);

            stopCamera();

            alert(
                'Unable to open camera. Please allow camera permission or use the upload option.'
            );

        }
    }


    // =====================================
    // CAPTURE RECEIPT
    // =====================================

    function captureReceipt() {

        if (!cameraStream || !video.videoWidth) {

            alert('Please open the camera first.');

            return;
        }

        canvas.width = video.videoWidth;

        canvas.height = video.videoHeight;

        const context = canvas.getContext('2d');

        context.drawImage(
            video,
            0,
            0,
            canvas.width,
            canvas.height
        );

        canvas.toBlob(function(blob) {

            if (!blob) {

                alert('Unable to capture image.');

                return;
            }

            const capturedFile = new File(

                [blob],

                'receipt-camera-' + Date.now() + '.jpg',

                {
                    type: 'image/jpeg'
                }

            );

            const dataTransfer = new DataTransfer();

            dataTransfer.items.add(capturedFile);

            receiptInput.files = dataTransfer.files;

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(capturedFile);

            preview.src = previewUrl;

            preview.style.display = 'block';

            video.style.display = 'none';

            placeholder.style.display = 'none';

            captureBtn.disabled = true;

            retakeBtn.style.display = 'inline-block';

            document.getElementById('fileName').textContent =
                capturedFile.name;

            stopCamera();

        }, 'image/jpeg', 0.95);

    }


    // =====================================
    // RETAKE PHOTO
    // =====================================

    function retakePhoto() {

        preview.style.display = 'none';

        receiptInput.value = '';

        document.getElementById('fileName').textContent =
            'No file selected';

        startCamera();

    }


    // =====================================
    // STOP CAMERA
    // =====================================

    function stopCamera() {

        if (cameraStream) {

            cameraStream.getTracks().forEach(function(track) {

                track.stop();

            });

            cameraStream = null;
        }

        video.srcObject = null;

    }


    // =====================================
    // CAMERA BUTTON EVENTS
    // =====================================

    startCameraBtn.addEventListener('click', startCamera);

    captureBtn.addEventListener('click', captureReceipt);

    retakeBtn.addEventListener('click', retakePhoto);


    // =====================================
    // UPLOAD FILE
    // =====================================

    receiptInput.addEventListener('change', function() {

        const fileName = document.getElementById('fileName');

        if (this.files.length > 0) {

            const file = this.files[0];

            if (!file.type.startsWith('image/')) {

                alert('Please select a valid image.');

                this.value = '';

                fileName.textContent = 'No file selected';

                return;
            }

            fileName.textContent = file.name;

            preview.style.display = 'none';

            placeholder.style.display = 'none';

            video.style.display = 'none';

            stopCamera();

        } else {

            fileName.textContent = 'No file selected';

        }

    });


    // =====================================
    // SCAN FORM SUBMISSION
    // =====================================

    scanForm.addEventListener('submit', function(event) {

        if (
            !receiptInput.files ||
            receiptInput.files.length === 0
        ) {

            event.preventDefault();

            alert('Please capture or upload a receipt first.');

            return;
        }

        stopCamera();

        const button = document.getElementById('scanSubmitBtn');

        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Scanning Receipt...';

    });


    // =====================================
    // STOP CAMERA WHEN LEAVING
    // =====================================

    window.addEventListener('pagehide', stopCamera);


    // =====================================
    // PRODUCT TABLE
    // =====================================

    let productIndex = {{ count($products ?? []) }};

    const tableBody = document.getElementById('productTableBody');


    function updateProductCount() {

        if (!tableBody) return;

        const count = tableBody.querySelectorAll('.product-row').length;

        document.getElementById('productCount').textContent = count;

    }


    // REMOVE PRODUCT
    function removeProductRow(button) {

        const row = button.closest('tr');

        if (!row) return;

        row.remove();

        updateProductCount();

    }


    // ADD PRODUCT
    function addProductRow() {

        if (!tableBody) return;

        const index = productIndex++;

        const row = document.createElement('tr');

        row.className = 'product-row';

        row.innerHTML = `

            <td>
                <input
                    type="text"
                    name="products[${index}][name]"
                    class="table-input name-input"
                    placeholder="Product name"
                    maxlength="255"
                    required
                >
            </td>

            <td>
                <input
                    type="text"
                    name="products[${index}][category]"
                    class="table-input category-input"
                    value="Uncategorized"
                    placeholder="Category"
                >
            </td>

            <td>
                <input
                    type="number"
                    name="products[${index}][measurement_value]"
                    class="table-input"
                    placeholder="Value"
                    min="0"
                    step="any"
                >
            </td>

            <td>
                <select
                    name="products[${index}][unit]"
                    class="table-select"
                    required
                >
                    <option value="Piece">Piece</option>
                    <option value="Kilogram (kg)">Kilogram (kg)</option>
                    <option value="Gram (g)">Gram (g)</option>
                    <option value="Liter (L)">Liter (L)</option>
                    <option value="Milliliter (ml)">Milliliter (ml)</option>
                    <option value="Pack">Pack</option>
                    <option value="Box">Box</option>
                    <option value="Bottle">Bottle</option>
                </select>
            </td>

            <td>
                <input
                    type="number"
                    name="products[${index}][selling_price]"
                    class="table-input"
                    placeholder="0.00"
                    min="0"
                    step="0.01"
                    required
                >
            </td>

            <td>
                <input
                    type="number"
                    name="products[${index}][package_price]"
                    class="table-input"
                    placeholder="Optional"
                    min="0"
                    step="0.01"
                >
            </td>

            <td>
                <input
                    type="number"
                    name="products[${index}][quantity]"
                    class="table-input"
                    value="1"
                    min="0"
                    step="any"
                    required
                >
            </td>

            <td>
                <input
                    type="number"
                    name="products[${index}][low_stock_threshold]"
                    class="table-input"
                    value="5"
                    min="0"
                    step="1"
                    required
                >
            </td>

            <td>
                <button
                    type="button"
                    class="delete-button"
                    onclick="removeProductRow(this)"
                    title="Remove product"
                >
                    <i class="fas fa-trash"></i>
                </button>
            </td>

        `;

        tableBody.appendChild(row);

        updateProductCount();

    }


    // =====================================
    // IMPORT VALIDATION
    // =====================================

    document.getElementById('importForm')?.addEventListener(
        'submit',
        function(event) {

            const rows = tableBody.querySelectorAll('.product-row');

            if (rows.length === 0) {

                event.preventDefault();

                alert('Please add at least one product.');

                return;
            }

            const button = document.getElementById('importButton');

            button.disabled = true;

            button.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Importing Products...';

        }
    );


    updateProductCount();

</script>

<!--photoPreview-->
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.querySelector('input[type="file"][name="receipt"]') || document.querySelector('input[type="file"]');
    var video = document.querySelector('video');
    if (!input) return;

    var title = [].filter.call(document.querySelectorAll('h1,h2,h3,h4,h5,p,div,span,strong'), function (e) {
        return e.textContent.trim() === 'Choose Receipt Image';
    })[0];
    var uploadBox = title ? title.parentElement : input.parentElement;
    var cameraBox = video ? video.parentElement : null;
    var overlay = null, url = null, fromCamera = false, fileName = '';

    function clearPreview() {
        if (overlay) { overlay.remove(); overlay = null; }
        if (url) { URL.revokeObjectURL(url); url = null; }
    }

    function show(box, file) {
        clearPreview();
        url = URL.createObjectURL(file);
        fileName = file.name;
        if (getComputedStyle(box).position === 'static') { box.style.position = 'relative'; }
        overlay = document.createElement('div');
        overlay.style.cssText = 'position:absolute;inset:0;z-index:20;background:#101b2d;border-radius:14px;overflow:hidden;';
        overlay.innerHTML = '<img alt="Receipt preview" style="width:100%;height:100%;object-fit:contain;">' +
            '<button type="button" style="position:absolute;top:10px;right:10px;border:0;border-radius:9px;padding:9px 14px;background:#b42318;color:#fff;font-weight:700;cursor:pointer;">&times; Remove</button>';
        overlay.querySelector('img').src = url;
        overlay.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); });
        overlay.querySelector('button').addEventListener('click', function () {
            var old = fileName;
            input.value = '';
            clearPreview();
            input.dispatchEvent(new Event('change', { bubbles: true }));
            [].forEach.call(document.querySelectorAll('p,span,div,small'), function (e) {
                if (!e.children.length && e.textContent.trim() === old) { e.textContent = 'No file selected'; }
            });
        });
        box.appendChild(overlay);
    }

    input.addEventListener('change', function () {
        var file = input.files[0];
        if (!file) { clearPreview(); return; }
        show(fromCamera && cameraBox ? cameraBox : uploadBox, file);
        fromCamera = false;
    });

    // Capture: kuhaon ang picture gikan sa camera ug ibutang sa file input
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('button');
        if (!btn || !video || btn.textContent.trim() !== 'Capture' || !video.videoWidth) return;
        e.preventDefault();
        e.stopImmediatePropagation();
        var canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        canvas.toBlob(function (blob) {
            var dt = new DataTransfer();
            dt.items.add(new File([blob], 'camera-receipt.jpg', { type: 'image/jpeg' }));
            input.files = dt.files;
            fromCamera = true;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }, 'image/jpeg', 0.95);
    }, true);
});
</script>
<!--/photoPreview-->
<!--inlineScan-->
<style>
    #scanResult .item { border:1px solid #EAD9A5; border-left:5px solid #d9a928; border-radius:14px; padding:14px; margin-bottom:12px; }
    #scanResult .fields { display:grid; grid-template-columns:repeat(auto-fit,minmax(130px,1fr)); gap:10px; }
    #scanResult label { display:block; font-size:11px; font-weight:700; }
    #scanResult input, #scanResult select { width:100%; padding:9px; margin-top:4px; border:1px solid #dce1e8; border-radius:8px; }
    #scanResult .foot { display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-top:10px; font-size:12px; }
    #scanResult .ask { max-width:340px; display:none; }
    #scanResult .del { border:0; background:#FDEDEC; color:#b42318; padding:8px 14px; border-radius:8px; font-weight:700; cursor:pointer; }
    #scanResult .btn { border:0; background:#d9a928; color:#172b4d; font-weight:800; padding:13px 22px; border-radius:11px; cursor:pointer; }
    #scanResult a.btn { display:none; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.querySelector('input[type="file"][name="receipt"]') || document.querySelector('input[type="file"]');
    var heads = [].filter.call(document.querySelectorAll('h1,h2,h3,h4,h5,div,span,strong'), function (e) {
        return e.textContent.trim() === 'Review Detected Products';
    });
    var card = heads.pop();
    while (card && card.textContent.indexOf('No scanned products yet') < 0) { card = card.parentElement; }
    if (!input || !card) return;

    var empty = [].filter.call(card.children, function (c) { return c.textContent.indexOf('No scanned products yet') > -1; })[0];
    var result = document.createElement('div');
    result.id = 'scanResult';
    result.style.marginTop = '16px';
    card.appendChild(result);

    function message(text, color) {
        if (empty) { empty.style.display = 'none'; }
        result.innerHTML = '';
        var p = document.createElement('p');
        p.style.cssText = 'text-align:center;padding:30px;color:' + color;
        p.textContent = text;
        result.appendChild(p);
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('button, input[type="submit"]');
        if (!btn || (btn.textContent || btn.value).indexOf('Scan Receipt') < 0) return;
        e.preventDefault();
        e.stopImmediatePropagation();

        if (!input.files.length) { message('Choose or capture a receipt first.', '#b42318'); return; }

        var data = new FormData();
        data.append('_token', '{{ csrf_token() }}');
        data.append('receipt', input.files[0]);
        btn.disabled = true;
        message('Scanning receipt...', '#7A8AA5');
        card.scrollIntoView({ behavior: 'smooth' });

        fetch("{{ action([\App\Http\Controllers\ReceiptScannerController::class, 'scan']) }}", {
            method: 'POST',
            body: data,
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) {
            return r.text().then(function (text) {
                if (!r.ok) {
                    var why = 'Scan failed (error ' + r.status + ').';
                    try { why = JSON.parse(text).message || why; } catch (x) {}
                    throw new Error(why);
                }
                return new DOMParser().parseFromString(text, 'text/html');
            });
        })
        .then(function (doc) {
            var list = doc.getElementById('list');
            if (!list) { throw new Error('Could not read the scan result. Refresh and try again.'); }
            result.innerHTML = '';
            var cats = doc.getElementById('cats');
            if (cats) { result.appendChild(document.importNode(cats, true)); }
            result.appendChild(document.importNode(list.closest('form'), true));
            [].forEach.call(doc.querySelectorAll('script'), function (s) {
                if (s.textContent.indexOf('var existing') > -1) {
                    var run = document.createElement('script');
                    run.textContent = s.textContent;
                    result.appendChild(run);
                }
            });
        })
        .catch(function (err) { message(err.message, '#b42318'); })
        .then(function () { btn.disabled = false; });
    }, true);
});
</script>
<!--/inlineScan-->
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

<script>
/* low-stock-link */
document.addEventListener('click', e => {
    let el = e.target;
    while (el && el !== document.body && !/(low|out of) stock alert/i.test(el.textContent)) el = el.parentElement;
    if (!el || el === document.body || el.textContent.length > 200) return;
    e.preventDefault();
    e.stopPropagation();
    const key = /low/i.test(el.textContent) ? 'low' : 'out';
    location.href = "{{ url('/inventory') }}?stock=" + key;
}, true);
</script>

<style>
/* table-align */
table th, table td{text-align:left!important;vertical-align:middle!important;padding-left:18px!important;padding-right:18px!important}
table th > *, table td > *{text-align:left!important;justify-content:flex-start!important;margin-left:0!important;margin-right:0!important}
</style>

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
