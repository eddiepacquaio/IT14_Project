@extends('layouts.inventory-bulk')

@section('title', 'Review Product Import')
@section('page_heading', 'Review Imported Products')
@section('page_description', 'Check the file rows and fix any listed issues in your original file before uploading it again.')

@section('content')
    <section class="bulk-card">
        <h2>Import check</h2>
        <p class="bulk-help">Category names are assigned to existing categories when they match. New names in this file will be added to your store when you save.</p>
        <div class="bulk-summary">
            <div class="bulk-summary-item">
                <small>Valid rows</small>
                <strong>{{ $validCount }}</strong>
            </div>
            <div class="bulk-summary-item">
                <small>Rows needing correction</small>
                <strong>{{ $invalidCount }}</strong>
            </div>
            <div class="bulk-summary-item">
                <small>Duplicate behavior</small>
                <strong>Never overwritten</strong>
            </div>
        </div>

        @if ($invalidCount > 0)
            <div class="bulk-alert bulk-alert--error" role="alert" style="margin-top: 16px;">
                Correct the invalid rows in your file and upload it again. No rows from this preview can be saved while issues remain.
            </div>
        @endif

        <div class="bulk-table-wrap" style="margin-top: 18px;">
            <table class="bulk-table">
                <thead>
                    <tr>
                        <th>Row</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Initial stock</th>
                        <th>Check</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['row_number'] }}</td>
                            <td>{{ $row['name'] ?: '—' }}</td>
                            <td>{{ $row['category'] ?: '—' }}</td>
                            <td>
                                @if ($row['selling_price'] !== '')
                                    @if (is_numeric($row['selling_price']))
                                        ₱{{ number_format((float) $row['selling_price'], 2) }}
                                    @else
                                        {{ $row['selling_price'] }}
                                    @endif
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($row['stock_quantity'] !== '')
                                    @if (is_numeric($row['stock_quantity']) && floor((float) $row['stock_quantity']) === (float) $row['stock_quantity'])
                                        {{ \App\Support\DisplayFormat::quantity($row['stock_quantity']) }}
                                    @else
                                        {{ $row['stock_quantity'] }}
                                    @endif
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($row['errors'] === [])
                                    <span class="bulk-status bulk-status--valid">Ready</span>
                                @else
                                    <span class="bulk-status bulk-status--invalid">Needs correction</span>
                                    <ul class="bulk-row-errors">
                                        @foreach ($row['errors'] as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bulk-actions">
            <a class="bulk-button-secondary" href="{{ route('inventory.import') }}">Upload Corrected File</a>
            @if ($validCount > 0 && $invalidCount === 0)
                <form action="{{ route('inventory.import.save', $token) }}" method="POST">
                    @csrf
                    <button class="bulk-button" type="submit">Save {{ $validCount }} Products</button>
                </form>
            @endif
        </div>
    </section>
@endsection
