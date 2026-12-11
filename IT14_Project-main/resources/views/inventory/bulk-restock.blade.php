@extends('layouts.inventory-bulk')

@section('title', 'Bulk Restock')
@section('page_heading', 'Bulk Restock')
@section('page_description', 'Choose existing products and enter the additional quantity for each one. The next screen shows your stock changes before saving.')

@section('content')
    @if ($products->isEmpty())
        <section class="bulk-card">
            <h2>No products to restock yet</h2>
            <p>Add products to your inventory first, then return here to update stock in one step.</p>
            <div class="bulk-actions">
                <a class="bulk-button" href="{{ route('inventory.bulk.create') }}">Bulk Add Products</a>
            </div>
        </section>
    @else
        <form action="{{ route('inventory.bulk.restock.preview') }}" method="POST" id="bulkRestockForm">
            @csrf
            <section class="bulk-card">
                <h2>Select products and quantities</h2>
                <p class="bulk-help">Only checked products will be updated. No new products will be created.</p>

                <div class="bulk-restock-list">
                    @foreach ($products as $product)
                        @php($selected = in_array((string) $product->id, array_map('strval', old('selected', [])), true))
                        <article class="bulk-restock-row" data-restock-row>
                            <input type="checkbox" name="selected[]" value="{{ $product->id }}" aria-label="Select {{ $product->name }}" @checked($selected) data-restock-check>
                            <div>
                                <div class="bulk-restock-name">{{ $product->name }}</div>
                                <div class="bulk-restock-meta">
                                    Current stock: {{ \App\Support\DisplayFormat::quantityWithUnit($product->stock_quantity, $product->unit ?? 'piece') }}
                                    @if ($product->category)
                                        &middot; {{ $product->category }}
                                    @endif
                                </div>
                            </div>
                            <div class="bulk-field">
                                <label for="quantity-{{ $product->id }}">Add quantity</label>
                                <input id="quantity-{{ $product->id }}" name="quantities[{{ $product->id }}]" type="number" min="1" max="2147483647" step="1" inputmode="numeric" value="{{ old('quantities.' . $product->id) }}" @disabled(!$selected) data-restock-quantity>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="bulk-actions">
                    <a class="bulk-button-secondary" href="{{ route('inventory.index') }}">Cancel</a>
                    <button class="bulk-button" type="submit">Review Stock Changes</button>
                </div>
            </section>
        </form>
    @endif

    <script>
        document.querySelectorAll('[data-restock-row]').forEach((row) => {
            const checkbox = row.querySelector('[data-restock-check]');
            const quantity = row.querySelector('[data-restock-quantity]');
            checkbox.addEventListener('change', () => {
                quantity.disabled = !checkbox.checked;
                if (checkbox.checked && !quantity.value) quantity.focus();
            });
        });
    </script>
@endsection
