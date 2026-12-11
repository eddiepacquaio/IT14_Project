@extends('layouts.inventory-bulk')

@section('title', 'Import Products')
@section('page_heading', 'Import Products from a File')
@section('page_description', 'Upload a CSV file or Excel workbook, review every row, then choose whether to save. Existing products are never silently overwritten.')

@section('content')
    <section class="bulk-card">
        <h2>1. Prepare your file</h2>
        <p>Use the sample template to keep the column names and order correct. Excel imports support .xlsx files and use the first worksheet.</p>
        <p class="bulk-help">Required columns: product_name, selling_price, and initial_stock_quantity. Category is optional. Stock must be a whole number.</p>
        <div class="bulk-actions">
            <a class="bulk-button-secondary" href="{{ route('inventory.import.template') }}">Download CSV Template</a>
        </div>
    </section>

    <section class="bulk-card">
        <h2>2. Upload and preview</h2>
        <form action="{{ route('inventory.import.preview') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="bulk-field">
                <label for="import-file">Choose a CSV or Excel file</label>
                <input id="import-file" name="file" type="file" accept=".csv,.xlsx,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
            </div>
            <p class="bulk-help">Maximum upload size: 10 MB. Files can contain up to 500 product rows.</p>
            <div class="bulk-actions">
                <a class="bulk-button-secondary" href="{{ route('inventory.index') }}">Cancel</a>
                <button class="bulk-button" type="submit">Preview Import</button>
            </div>
        </form>
    </section>
@endsection
