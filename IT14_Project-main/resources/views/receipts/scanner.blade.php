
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

        .table-scroll-hint {
            color: var(--muted);
            display: none;
            font-size: 12px;
            margin: 0 0 8px;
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

        html,
        body {
            min-height: 100%;
        }

        body.receipt-scanner-page {
            background: #0c1522;
            color: #fff;
            overflow-x: hidden;
            padding-bottom: 0 !important;
        }

        body.receipt-scanner-page .responsive-navigation {
            display: none !important;
        }

        .receipt-scanner-page .page {
            display: flex;
            flex-direction: column;
            margin: 0 auto;
            max-width: 1440px;
            min-height: 100dvh;
            padding: 14px 20px 20px;
            width: 100%;
        }

        .receipt-scanner-page .page-header {
            align-items: center;
            flex: 0 0 auto;
            gap: 12px;
            margin: 0 auto 12px;
            max-width: 1120px;
            width: 100%;
        }

        .receipt-scanner-page .page-header h1 {
            color: #fff;
            font-size: 17px;
            font-weight: 700;
        }

        .receipt-scanner-page .page-header h1 i {
            color: var(--gold);
            margin-right: 7px;
        }

        .receipt-scanner-page .page-header p {
            display: none;
        }

        .receipt-scanner-page .back-button {
            align-items: center;
            background: rgb(255 255 255 / 8%);
            border-color: rgb(255 255 255 / 14%);
            color: #fff;
            display: inline-flex;
            font-size: 13px;
            justify-content: center;
            min-height: 44px;
            padding: 8px 13px;
        }

        .receipt-scanner-page .alert {
            margin: 0 auto 12px;
            max-width: 1120px;
            width: 100%;
        }

        .scanner-experience {
            display: flex;
            flex: 1 1 auto;
            flex-direction: column;
            margin: 0 auto;
            max-width: 1120px;
            min-height: 0;
            width: 100%;
        }

        .scanner-experience[hidden] {
            display: none;
        }

        .scan-workspace {
            align-items: stretch;
            display: grid;
            flex: 1 1 auto;
            gap: 16px;
            grid-template-columns: minmax(0, 1fr);
            min-height: 0;
        }

        .camera-stage {
            align-items: center;
            background: #050a11;
            border: 1px solid rgb(255 255 255 / 14%);
            border-radius: 20px;
            display: flex;
            justify-content: center;
            min-height: 360px;
            overflow: hidden;
            position: relative;
        }

        #cameraVideo,
        #capturedPreview {
            background: #050a11;
            height: 100%;
            inset: 0;
            max-height: none;
            min-height: 0;
            object-fit: cover;
            position: absolute;
            width: 100%;
        }

        #capturedPreview {
            object-fit: contain;
            z-index: 2;
        }

        .camera-placeholder {
            align-items: center;
            display: flex;
            flex-direction: column;
            gap: 8px;
            inset: 0;
            justify-content: center;
            padding: 24px;
            position: absolute;
            z-index: 1;
        }

        .camera-placeholder i {
            color: var(--gold);
            font-size: 30px;
        }

        .camera-placeholder h4 {
            font-size: 15px;
            margin: 0;
        }

        .camera-placeholder p {
            color: #c1ccda;
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
            max-width: 300px;
        }

        .scan-guide {
            aspect-ratio: .68;
            border: 2px solid rgb(255 255 255 / 88%);
            border-radius: 12px;
            box-shadow: 0 0 0 999px rgb(3 8 15 / 40%);
            max-height: 78%;
            max-width: 76%;
            pointer-events: none;
            position: relative;
            width: min(68%, 390px);
            z-index: 3;
        }

        .scan-guide::before {
            background: rgb(9 17 29 / 74%);
            border-radius: 6px;
            color: #fff;
            content: "Align receipt";
            font-size: 12px;
            font-weight: 700;
            left: 50%;
            padding: 7px 10px;
            position: absolute;
            top: -38px;
            transform: translateX(-50%);
            white-space: nowrap;
        }

        .camera-controls {
            align-items: center;
            display: flex;
            flex-direction: column;
            gap: 14px;
            justify-content: center;
            padding: 12px 0 0;
        }

        .camera-status {
            color: #c8d1dd;
            font-size: 13px;
            line-height: 1.45;
            min-height: 20px;
            text-align: center;
        }

        .camera-status[data-state="error"] {
            color: #ffc2bd;
        }

        .camera-control-row {
            align-items: center;
            display: flex;
            gap: clamp(18px, 6vw, 42px);
            justify-content: center;
            width: 100%;
        }

        .gallery-button,
        .flashlight-button,
        .try-camera-button,
        .retake-button,
        .scan-submit-button {
            align-items: center;
            border: 1px solid rgb(255 255 255 / 20%);
            border-radius: 14px;
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            gap: 8px;
            justify-content: center;
            min-height: 48px;
            padding: 10px 14px;
            text-decoration: none;
        }

        .gallery-button,
        .flashlight-button,
        .try-camera-button,
        .retake-button {
            background: rgb(255 255 255 / 9%);
        }

        .flashlight-button[hidden],
        .try-camera-button[hidden],
        .capture-button[hidden],
        .camera-placeholder[hidden],
        #cameraVideo[hidden],
        #capturedPreview[hidden],
        #scanSubmitBtn[hidden],
        #retakeBtn[hidden] {
            display: none !important;
        }

        .flashlight-button[aria-pressed="true"] {
            background: #f0c75e;
            border-color: #f0c75e;
            color: #172b4d;
        }

        .capture-button {
            align-items: center;
            background: transparent;
            border: 4px solid #fff;
            border-radius: 50%;
            color: #172b4d;
            cursor: pointer;
            display: inline-flex;
            flex: 0 0 auto;
            height: 78px;
            justify-content: center;
            min-width: 78px;
            padding: 5px;
            width: 78px;
        }

        .capture-button span {
            align-items: center;
            background: #fff;
            border-radius: 50%;
            display: flex;
            font-size: 22px;
            height: 100%;
            justify-content: center;
            width: 100%;
        }

        .capture-button:disabled {
            cursor: not-allowed;
            opacity: .42;
        }

        .scan-submit-button {
            background: var(--gold);
            border: 0;
            color: #172b4d;
            min-width: 150px;
        }

        .scan-submit-button:disabled {
            cursor: wait;
            opacity: .7;
        }

        .receipt-file-input {
            height: 1px;
            opacity: 0;
            overflow: hidden;
            position: absolute;
            width: 1px;
        }

        .scan-help {
            color: #aab6c5;
            font-size: 12px;
            line-height: 1.45;
            margin: 0;
            text-align: center;
        }

        .receipt-scanner-page .panel {
            background: #fff;
            border-radius: 16px;
            color: var(--navy);
            margin: 18px auto;
            max-width: 1120px;
            width: 100%;
        }

        .review-toolbar {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: space-between;
            margin: 16px 0;
        }

        .review-toolbar .scan-submit-button {
            color: #172b4d;
        }

        .import-mode-options {
            background: #f7f8fa;
            border: 1px solid var(--border);
            border-radius: 12px;
            display: grid;
            gap: 10px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin-bottom: 18px;
            padding: 14px;
        }

        .import-mode-options legend {
            color: var(--navy);
            font-size: 13px;
            font-weight: 800;
            padding: 0 4px;
        }

        .import-mode-choice {
            align-items: flex-start;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            gap: 10px;
            line-height: 1.45;
            min-height: 64px;
            padding: 12px;
        }

        .import-mode-choice input {
            accent-color: var(--navy);
            flex: 0 0 auto;
            margin-top: 3px;
        }

        .import-mode-choice strong,
        .import-mode-choice small {
            display: block;
        }

        .import-mode-choice strong {
            font-size: 13px;
        }

        .import-mode-choice small {
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .receipt-total {
            align-items: center;
            background: #fff8e6;
            border: 1px solid #f1dfae;
            border-radius: 10px;
            color: var(--navy);
            display: flex;
            gap: 10px;
            justify-content: space-between;
            margin: 14px 0;
            padding: 12px 15px;
        }

        .receipt-total strong {
            font-size: 17px;
        }

        @media (max-width: 600px) {
            .receipt-scanner-page .page {
                height: 100dvh;
                min-height: 100dvh;
                overflow: hidden;
                padding: max(8px, env(safe-area-inset-top)) 10px max(10px, env(safe-area-inset-bottom));
            }

            .receipt-scanner-page .page-header {
                margin-bottom: 8px;
            }

            .scan-workspace {
                grid-template-rows: minmax(0, 1fr) auto;
            }

            .receipt-scanner-page .page-header h1 {
                font-size: 15px;
            }

            .receipt-scanner-page .back-button {
                border: 0;
                font-size: 0;
                min-height: 42px;
                padding: 10px;
                width: 42px;
            }

            .receipt-scanner-page .back-button i {
                font-size: 16px;
            }

            .camera-stage {
                border-radius: 16px;
                flex: 1 1 auto;
                min-height: 0;
            }

            .scan-guide {
                max-height: 70%;
                width: min(66%, 320px);
            }

            .camera-controls {
                flex: 0 0 auto;
                gap: 9px;
                padding: 10px 0 2px;
            }

            .camera-control-row {
                gap: clamp(14px, 7vw, 32px);
            }

            .capture-button {
                height: 76px;
                min-width: 76px;
                width: 76px;
            }

            .gallery-button,
            .flashlight-button,
            .try-camera-button,
            .retake-button {
                border-radius: 12px;
                font-size: 12px;
                min-height: 46px;
                padding: 9px 11px;
            }

            .scan-submit-button {
                min-height: 50px;
            }

            .scan-help {
                font-size: 11px;
            }

            .import-mode-options {
                grid-template-columns: minmax(0, 1fr);
            }

            .table-wrapper {
                border: 0;
                overflow: visible;
            }

            .product-table {
                border-collapse: separate;
                border-spacing: 0;
                display: block;
                min-width: 0;
                width: 100%;
            }

            .product-table thead {
                clip: rect(0, 0, 0, 0);
                clip-path: inset(50%);
                height: 1px;
                overflow: hidden;
                position: absolute;
                white-space: nowrap;
                width: 1px;
            }

            .product-table tbody,
            .product-table tr {
                display: grid;
                min-width: 0;
                width: 100%;
            }

            .product-table tbody {
                gap: 10px;
            }

            .product-table tr {
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 12px;
                padding: 6px 12px;
            }

            .product-table td {
                align-items: center;
                border-top: 1px solid #eef0f2;
                display: grid;
                gap: 8px;
                grid-template-columns: minmax(0, 35%) minmax(0, 1fr);
                min-width: 0;
                padding: 8px 0;
            }

            .product-table td:first-child {
                border-top: 0;
            }

            .product-table td::before {
                color: #64748b;
                content: attr(data-label);
                font-size: 10px;
                font-weight: 700;
                line-height: 1.4;
                text-transform: uppercase;
            }

            .table-input,
            .table-select,
            .name-input,
            .category-input {
                min-width: 0;
            }

            .receipt-scanner-page .panel {
                margin-top: 12px;
                max-height: calc(100dvh - 82px);
                overflow: auto;
                padding: 16px;
            }
        }

        @media (min-width: 601px) and (max-width: 1024px) {
            .table-scroll-hint {
                display: block;
            }
        }

        @media (min-width: 601px) and (orientation: portrait) {
            .receipt-scanner-page .page {
                padding: 20px clamp(20px, 5vw, 52px);
            }

            .camera-stage {
                height: min(67dvh, 760px);
            }

            .camera-controls {
                min-height: 120px;
            }

            .scan-guide {
                max-height: 78%;
                width: min(52%, 400px);
            }
        }

        @media (min-width: 601px) and (orientation: landscape) {
            .receipt-scanner-page .page {
                padding: 12px 24px;
            }

            .receipt-scanner-page .page-header {
                margin-bottom: 8px;
                max-width: 1280px;
            }

            .scan-workspace {
                align-items: center;
                gap: 24px;
                grid-template-columns: minmax(0, 1fr) 230px;
            }

            .camera-stage {
                height: min(78dvh, 760px);
                min-height: 320px;
            }

            .camera-controls {
                align-items: stretch;
                gap: 18px;
                padding: 18px 0;
            }

            .camera-control-row {
                flex-direction: column;
                gap: 16px;
            }

            .camera-control-row .gallery-button,
            .camera-control-row .flashlight-button {
                width: 100%;
            }

            .camera-control-row .capture-button {
                height: 88px;
                min-width: 88px;
                width: 88px;
            }

            .scan-guide {
                max-height: 78%;
                width: min(44%, 410px);
            }

            .camera-status,
            .scan-help {
                text-align: center;
            }
        }

        @media (max-width: 600px) and (orientation: landscape) {
            .receipt-scanner-page .page {
                padding: 5px 10px;
            }

            .receipt-scanner-page .page-header {
                margin-bottom: 4px;
            }

            .scan-workspace {
                grid-template-columns: minmax(0, 1fr);
                grid-template-rows: minmax(0, 1fr) auto;
            }

            .camera-stage {
                height: calc(100dvh - 132px);
                min-height: 170px;
            }

            .camera-controls {
                gap: 5px;
                padding: 5px 0 0;
            }

            .camera-control-row {
                gap: 14px;
            }

            .camera-control-row .capture-button {
                height: 58px;
                min-width: 58px;
                width: 58px;
            }

            .scan-help {
                font-size: 10px;
            }
        }

        @media (min-width: 601px) and (max-width: 850px) and (orientation: landscape) {
            .receipt-scanner-page .page {
                padding: 8px 14px;
            }

            .receipt-scanner-page .page-header {
                margin-bottom: 5px;
            }

            .scan-workspace {
                align-items: stretch;
                grid-template-columns: minmax(0, 1fr) 180px;
            }

            .camera-stage {
                height: calc(100dvh - 84px);
                min-height: 220px;
            }

            .camera-controls {
                gap: 8px;
                padding: 5px 0;
            }

            .camera-control-row {
                flex-direction: column;
                gap: 8px;
            }

            .camera-control-row .capture-button {
                height: 66px;
                min-width: 66px;
                width: 66px;
            }

            .scan-guide {
                max-height: 72%;
                width: min(50%, 280px);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
        <x-responsive-assets />
</head>

<body class="receipt-scanner-page">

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

    <section class="scanner-experience" id="scanExperience" @if(count($products ?? []) > 0 || !empty($ocrText ?? '')) hidden @endif>
        <form
            action="{{ route('receipt.scan') }}"
            method="POST"
            enctype="multipart/form-data"
            id="receiptScanForm"
            class="scan-workspace">
            @csrf

            <div class="camera-stage" id="cameraStage">
                <video id="cameraVideo" autoplay playsinline muted hidden></video>
                <div class="camera-placeholder" id="cameraPlaceholder">
                    <i class="fas fa-camera" aria-hidden="true"></i>
                    <h4 id="cameraPlaceholderTitle">Opening camera</h4>
                    <p id="cameraPlaceholderText">Allow camera access to scan a receipt.</p>
                </div>
                <div class="scan-guide" id="scanGuide" aria-hidden="true"></div>
                <img id="capturedPreview" alt="Receipt photo preview" hidden>
                <canvas id="cameraCanvas" hidden></canvas>
            </div>

            <div class="camera-controls">
                <p class="camera-status" id="cameraStatus" role="status" aria-live="polite">
                    Requesting camera access…
                </p>

                <div class="camera-control-row">
                    <label for="receiptInput" class="gallery-button">
                        <i class="fas fa-image" aria-hidden="true"></i>
                        Gallery
                    </label>
                    <button
                        type="button"
                        class="flashlight-button"
                        id="flashlightBtn"
                        aria-label="Turn on flashlight"
                        aria-pressed="false"
                        hidden>
                        <i class="fas fa-bolt" aria-hidden="true"></i>
                        Flash
                    </button>
                    <button
                        type="button"
                        class="capture-button"
                        id="captureBtn"
                        aria-label="Capture receipt"
                        disabled>
                        <span><i class="fas fa-camera" aria-hidden="true"></i></span>
                    </button>
                    <button type="button" class="retake-button" id="retakeBtn" hidden>
                        <i class="fas fa-rotate-left" aria-hidden="true"></i>
                        Retake
                    </button>
                    <button type="submit" class="scan-submit-button" id="scanSubmitBtn" hidden>
                        <i class="fas fa-check" aria-hidden="true"></i>
                        Use Photo
                    </button>
                </div>

                <button type="button" class="try-camera-button" id="startCameraBtn" hidden>
                    <i class="fas fa-camera" aria-hidden="true"></i>
                    Try camera again
                </button>

                <p class="scan-help">Fit the full receipt inside the frame.</p>
            </div>

            <input
                type="file"
                name="receipt"
                id="receiptInput"
                class="receipt-file-input"
                accept="image/jpeg,image/png,image/webp"
                capture="environment"
                required>
            <span id="fileName" hidden></span>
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

            <div class="review-toolbar">
                <span>Confirm receipt details before updating inventory.</span>
                <button type="button" class="scan-submit-button" id="showScannerBtn">
                    <i class="fas fa-camera" aria-hidden="true"></i>
                    Scan another receipt
                </button>
            </div>

            @if(!is_null($ocrTotal ?? null))
                <div class="receipt-total" role="status">
                    <span>Receipt total detected</span>
                    <strong>₱{{ number_format((float) $ocrTotal, 2) }}</strong>
                </div>
            @endif

            <form
                action="{{ route('receipt.import') }}"
                method="POST"
                id="importForm">

                @csrf

                <fieldset class="import-mode-options">
                    <legend>How should detected products be applied?</legend>
                    <label class="import-mode-choice">
                        <input
                            type="radio"
                            name="import_mode"
                            value="add_new"
                            {{ old('import_mode', 'update_stock') === 'add_new' ? 'checked' : '' }}>
                        <span>
                            <strong>Add new products</strong>
                            <small>Existing matches are skipped; current details are kept.</small>
                        </span>
                    </label>
                    <label class="import-mode-choice">
                        <input
                            type="radio"
                            name="import_mode"
                            value="update_stock"
                            {{ old('import_mode', 'update_stock') === 'update_stock' ? 'checked' : '' }}>
                        <span>
                            <strong>Update stock quantities</strong>
                            <small>Add quantities to matches; create only products not found.</small>
                        </span>
                    </label>
                </fieldset>

                <p class="table-scroll-hint">Scroll the product table horizontally to review all fields.</p>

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
        @if(!empty($ocrText) || !is_null($ocrTotal ?? null))

        <section class="panel">

            <h2 class="section-title">
                <i class="fas fa-boxes-stacked"></i>
                Review Detected Products
            </h2>

            @if(!empty($ocrText))
                <div class="review-toolbar">
                    <span>No products were recognized. Try another photo or correct the receipt manually.</span>
                    <button type="button" class="scan-submit-button" id="showScannerBtn">
                        <i class="fas fa-camera" aria-hidden="true"></i>
                        Scan another receipt
                    </button>
                </div>
            @endif

            @if(!is_null($ocrTotal ?? null))
                <div class="receipt-total" role="status">
                    <span>Receipt total detected</span>
                    <strong>₱{{ number_format((float) $ocrTotal, 2) }}</strong>
                </div>
            @endif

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
    const scanSubmitBtn = document.getElementById('scanSubmitBtn');
    const cameraStatus = document.getElementById('cameraStatus');
    const flashlightBtn = document.getElementById('flashlightBtn');
    const scanGuide = document.getElementById('scanGuide');
    const scanExperience = document.getElementById('scanExperience');

    const scanForm = document.getElementById('receiptScanForm');

    let previewUrl = null;

    const hasPendingReview = @json(count($products ?? []) > 0 || !empty($ocrText ?? ''));

    function setCameraStatus(message, state = 'info') {
        cameraStatus.textContent = message;
        cameraStatus.dataset.state = state;
    }


    // =====================================
    // OPEN CAMERA
    // =====================================

    async function startCamera() {

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            setCameraStatus(
                window.isSecureContext
                    ? 'This browser does not support camera access. Choose a receipt photo instead.'
                    : 'Camera access requires HTTPS. Choose a receipt photo instead.',
                'error'
            );
            startCameraBtn.hidden = false;
            scanGuide.hidden = true;
            return;
        }

        try {
            stopCamera();
            setCameraStatus('Opening the rear camera…');
            startCameraBtn.hidden = true;
            captureBtn.hidden = false;
            captureBtn.disabled = true;
            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: {
                        ideal: 'environment'
                    },
                    width: {
                        ideal: 1600
                    },
                    height: {
                        ideal: 1200
                    }
                },
                audio: false
            });

            video.srcObject = cameraStream;
            await video.play();
            video.hidden = false;
            video.style.display = 'block';
            preview.hidden = true;
            preview.style.display = 'none';
            placeholder.hidden = false;
            placeholder.style.display = 'none';
            scanGuide.hidden = false;
            captureBtn.disabled = false;
            retakeBtn.hidden = true;
            retakeBtn.style.display = 'none';
            scanSubmitBtn.hidden = true;
            scanSubmitBtn.style.display = 'none';

            const track = cameraStream.getVideoTracks()[0];
            const capabilities = track.getCapabilities?.();
            flashlightBtn.hidden = !capabilities?.torch;
            flashlightBtn.setAttribute('aria-pressed', 'false');
            flashlightBtn.setAttribute('aria-label', 'Turn on flashlight');
            setCameraStatus('Center the full receipt inside the guide.');
        } catch (error) {
            console.error(error);
            stopCamera();
            video.hidden = true;
            video.style.display = 'none';
            placeholder.hidden = false;
            placeholder.style.display = 'flex';
            scanGuide.hidden = true;
            document.getElementById('cameraPlaceholderTitle').textContent = 'Camera unavailable';
            document.getElementById('cameraPlaceholderText').textContent =
                error.name === 'NotAllowedError' || error.name === 'PermissionDeniedError'
                    ? 'Camera permission is blocked. Allow access in browser settings or choose a photo.'
                    : error.name === 'NotFoundError'
                        ? 'No camera was found. Choose a receipt photo to continue.'
                        : 'The camera could not start. Choose a photo or try again.';
            setCameraStatus(
                document.getElementById('cameraPlaceholderText').textContent,
                'error'
            );
            captureBtn.hidden = true;
            startCameraBtn.hidden = false;
        }
    }


    // =====================================
    // CAPTURE RECEIPT
    // =====================================

    function captureReceipt() {
        if (!cameraStream || !video.videoWidth) {
            setCameraStatus('The camera is not ready yet. Try again or choose a photo.', 'error');
            return;
        }

        const scale = Math.min(1, 1800 / Math.max(video.videoWidth, video.videoHeight));
        canvas.width = Math.round(video.videoWidth * scale);
        canvas.height = Math.round(video.videoHeight * scale);
        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        canvas.toBlob(function(blob) {
            if (!blob) {
                setCameraStatus('Unable to capture the photo. Try again.', 'error');
                return;
            }

            const capturedFile = new File([blob], 'receipt-camera-' + Date.now() + '.jpg', {
                type: 'image/jpeg'
            });
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(capturedFile);
            receiptInput.files = dataTransfer.files;
            displayReceiptPhoto(capturedFile);
        }, 'image/jpeg', 0.84);
    }

    function displayReceiptPhoto(file) {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        preview.hidden = false;
        preview.style.display = 'block';
        video.hidden = true;
        video.style.display = 'none';
        placeholder.hidden = true;
        placeholder.style.display = 'none';
        scanGuide.hidden = true;
        captureBtn.hidden = true;
        captureBtn.disabled = true;
        retakeBtn.hidden = false;
        retakeBtn.style.display = 'inline-flex';
        scanSubmitBtn.hidden = false;
        scanSubmitBtn.style.display = 'inline-flex';
        startCameraBtn.hidden = true;
        flashlightBtn.hidden = true;
        setCameraStatus('Photo ready. Choose Retake or Use Photo.');
        stopCamera();
    }


    // =====================================
    // RETAKE PHOTO
    // =====================================

    function retakePhoto() {
        setCameraStatus('Opening the rear camera…');
        preview.style.display = 'none';
        preview.hidden = true;
        receiptInput.value = '';
        retakeBtn.hidden = true;
        retakeBtn.style.display = 'none';
        scanSubmitBtn.hidden = true;
        scanSubmitBtn.style.display = 'none';
        captureBtn.hidden = false;
        scanGuide.hidden = false;
        document.getElementById('cameraPlaceholderTitle').textContent = 'Opening camera';
        document.getElementById('cameraPlaceholderText').textContent = 'Allow camera access to scan a receipt.';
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
        flashlightBtn.hidden = true;
        flashlightBtn.setAttribute('aria-pressed', 'false');
    }


    // =====================================
    // CAMERA BUTTON EVENTS
    // =====================================

    startCameraBtn.addEventListener('click', startCamera);

    captureBtn.addEventListener('click', captureReceipt);

    retakeBtn.addEventListener('click', retakePhoto);

    flashlightBtn.addEventListener('click', async function() {
        const track = cameraStream?.getVideoTracks()[0];
        const isOn = flashlightBtn.getAttribute('aria-pressed') === 'true';

        if (!track || !track.getCapabilities?.().torch) {
            flashlightBtn.hidden = true;
            return;
        }

        try {
            await track.applyConstraints({
                advanced: [{torch: !isOn}]
            });
            flashlightBtn.setAttribute('aria-pressed', String(!isOn));
            flashlightBtn.setAttribute(
                'aria-label',
                isOn ? 'Turn on flashlight' : 'Turn off flashlight'
            );
        } catch (error) {
            console.warn('Flashlight control is unavailable.', error);
            setCameraStatus('Flashlight is not available on this camera.', 'error');
        }
    });


    // =====================================
    // UPLOAD FILE
    // =====================================

    receiptInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            const file = this.files[0];

            if (
                (file.type && !file.type.startsWith('image/')) ||
                file.size > 5 * 1024 * 1024
            ) {
                setCameraStatus(
                    file.size > 5 * 1024 * 1024
                        ? 'Choose an image smaller than 5 MB.'
                        : 'Choose a valid receipt image.',
                    'error'
                );
                this.value = '';
                return;
            }

            displayReceiptPhoto(file);
        }
    });

    document.getElementById('showScannerBtn')?.addEventListener('click', async function() {
        scanExperience.hidden = false;
        await startCamera();
        scanExperience.scrollIntoView({behavior: 'smooth', block: 'start'});
    });

    if (!hasPendingReview) {
        startCamera();
    }


    // =====================================
    // SCAN FORM SUBMISSION
    // =====================================

    scanForm.addEventListener('submit', function(event) {

        if (
            !receiptInput.files ||
            receiptInput.files.length === 0
        ) {
            event.preventDefault();
            setCameraStatus('Capture or choose a receipt photo first.', 'error');
            return;
        }

        stopCamera();

        scanSubmitBtn.disabled = true;
        scanSubmitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Reading receipt…';
        setCameraStatus('Reading receipt. This may take a moment.');
    });


    // =====================================
    // STOP CAMERA WHEN LEAVING
    // =====================================

    window.addEventListener('pagehide', stopCamera);
    window.addEventListener('beforeunload', stopCamera);


    // =====================================
    // PRODUCT TABLE
    // =====================================

    let productIndex = {{ count($products ?? []) }};

    const tableBody = document.getElementById('productTableBody');
    const productTable = tableBody?.closest('table');

    function labelProductRows() {
        if (!tableBody || !productTable) return;

        const labels = Array.from(productTable.querySelectorAll('thead th'), function(header) {
            return header.textContent.trim();
        });

        tableBody.querySelectorAll('tr').forEach(function(row) {
            row.querySelectorAll('td').forEach(function(cell, index) {
                cell.dataset.label = labels[index] || '';
            });
        });
    }

    labelProductRows();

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

        labelProductRows();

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

</body>
</html>
