@extends('layouts.inventory-bulk')

@section('title', 'Stock History')
@section('page_heading', 'Stock Movement History')
@section('page_description', 'Review recent stock additions, adjustments, sales, and removals for your store.')

@section('content')
    <section class="bulk-card">
        <h2>Recent movements</h2>
        <p class="bulk-help">Showing up to the latest 250 stock movements.</p>

        @if ($movements->isEmpty())
            <p>No stock movements have been recorded yet.</p>
        @else
            <div class="bulk-table-wrap">
                <table class="bulk-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Product</th>
                            <th>Movement</th>
                            <th>Quantity</th>
                            <th>Stock before</th>
                            <th>Stock after</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movements as $movement)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($movement->created_at)->format('M j, Y g:i A') }}</td>
                                <td>{{ $movement->product_name }}</td>
                                <td>{{ \Illuminate\Support\Str::headline($movement->movement_type) }}</td>
                                <td>{{ \App\Support\DisplayFormat::quantity($movement->quantity) }}</td>
                                <td>{{ \App\Support\DisplayFormat::quantity($movement->stock_before) }}</td>
                                <td>{{ \App\Support\DisplayFormat::quantity($movement->stock_after) }}</td>
                                <td>{{ $movement->notes ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
