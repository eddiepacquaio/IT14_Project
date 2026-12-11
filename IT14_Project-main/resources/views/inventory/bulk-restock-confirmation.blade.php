@extends('layouts.inventory-bulk')

@section('title', 'Confirm Bulk Restock')
@section('page_heading', 'Confirm Stock Changes')
@section('page_description', 'Review the quantities and resulting stock levels. Nothing changes until you confirm below.')

@section('content')
    <section class="bulk-card">
        <h2>Restock summary</h2>
        <div class="bulk-summary">
            <div class="bulk-summary-item">
                <small>Products selected</small>
                <strong>{{ count($entries) }}</strong>
            </div>
            <div class="bulk-summary-item">
                <small>Total units added</small>
                <strong>{{ \App\Support\DisplayFormat::quantity(collect($entries)->sum('quantity')) }}</strong>
            </div>
            <div class="bulk-summary-item">
                <small>Operation</small>
                <strong>Update existing stock</strong>
            </div>
        </div>

        <div class="bulk-table-wrap" style="margin-top: 18px;">
            <table class="bulk-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Current stock</th>
                        <th>Adding</th>
                        <th>New stock</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entries as $entry)
                        <tr>
                            <td>{{ $entry['name'] }}</td>
                            <td>{{ \App\Support\DisplayFormat::quantityWithUnit($entry['stock_before'], $entry['unit'] ?? null) }}</td>
                            <td>+{{ \App\Support\DisplayFormat::quantityWithUnit($entry['quantity'], $entry['unit'] ?? null) }}</td>
                            <td><strong>{{ \App\Support\DisplayFormat::quantityWithUnit($entry['stock_after'], $entry['unit'] ?? null) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form action="{{ route('inventory.bulk.restock.store') }}" method="POST">
            @csrf
            @foreach ($entries as $entry)
                <input type="hidden" name="selected[]" value="{{ $entry['product_id'] }}">
                <input type="hidden" name="quantities[{{ $entry['product_id'] }}]" value="{{ $entry['quantity'] }}">
                <input type="hidden" name="stock_before[{{ $entry['product_id'] }}]" value="{{ $entry['stock_before'] }}">
            @endforeach
            <div class="bulk-actions">
                <a class="bulk-button-secondary" href="{{ route('inventory.bulk.restock') }}">Go Back</a>
                <button class="bulk-button" type="submit">Confirm and Save Restock</button>
            </div>
        </form>
    </section>
@endsection
