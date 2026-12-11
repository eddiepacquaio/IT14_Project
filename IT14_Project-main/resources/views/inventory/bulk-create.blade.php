@extends('layouts.inventory-bulk')

@section('title', 'Bulk Add Products')
@section('page_heading', 'Bulk Add Products')
@section('page_description', 'Add several products in one save. Each product will be checked for possible duplicates before anything is added.')

@section('content')
    <form action="{{ route('inventory.bulk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <section class="bulk-card">
            <h2>Product details</h2>
            <p class="bulk-help">Add up to 100 products. An existing product with the same name will never be overwritten.</p>

            @php($productRows = old('products', [[]]))
            <div class="bulk-product-list" id="bulkProductRows">
                @foreach ($productRows as $index => $product)
                    <article class="bulk-product-row" data-product-row>
                        <div class="bulk-row-heading">
                            <strong data-row-number>Product {{ $loop->iteration }}</strong>
                            <button class="bulk-button-danger" type="button" data-remove-row>Remove</button>
                        </div>
                        <div class="bulk-grid">
                            <div class="bulk-field">
                                <label for="product-{{ $index }}-name">Product name</label>
                                <input id="product-{{ $index }}-name" name="products[{{ $index }}][name]" value="{{ $product['name'] ?? '' }}" maxlength="255" required>
                            </div>
                            <div class="bulk-field">
                                <label for="product-{{ $index }}-category">Category</label>
                                @php($defaultCategoryId = $categories->firstWhere('name', 'Other')->id ?? '')
                                <select id="product-{{ $index }}-category" name="products[{{ $index }}][category_id]" required>
                                    @foreach ($categories as $category)
                                        <option
                                            value="{{ $category->id }}"
                                            @selected((string) ($product['category_id'] ?? $defaultCategoryId) === (string) $category->id)
                                        >
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="bulk-field">
                                <label for="product-{{ $index }}-price">Selling price (₱)</label>
                                <input id="product-{{ $index }}-price" name="products[{{ $index }}][selling_price]" type="number" min="0" max="9999999999.99" step="0.01" value="{{ $product['selling_price'] ?? '' }}" inputmode="decimal" required>
                            </div>
                            <div class="bulk-field">
                                <label for="product-{{ $index }}-stock">Initial stock quantity</label>
                                <input id="product-{{ $index }}-stock" name="products[{{ $index }}][stock_quantity]" type="number" min="0" max="2147483647" step="1" value="{{ $product['stock_quantity'] ?? '' }}" inputmode="numeric" required>
                            </div>
                        </div>
                        <div class="bulk-field bulk-file-field">
                            <label for="product-{{ $index }}-image">Product image (optional)</label>
                            <input id="product-{{ $index }}-image" name="products[{{ $index }}][image]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        </div>
                    </article>
                @endforeach
            </div>

            <template id="bulkProductTemplate">
                <article class="bulk-product-row" data-product-row>
                    <div class="bulk-row-heading">
                        <strong data-row-number></strong>
                        <button class="bulk-button-danger" type="button" data-remove-row>Remove</button>
                    </div>
                    <div class="bulk-grid">
                        <div class="bulk-field">
                            <label data-label="name">Product name</label>
                            <input data-field="name" maxlength="255" required>
                        </div>
                        <div class="bulk-field">
                            <label data-label="category">Category</label>
                            <select data-field="category_id" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected($category->name === 'Other')>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="bulk-field">
                            <label data-label="selling_price">Selling price (₱)</label>
                            <input data-field="selling_price" type="number" min="0" max="9999999999.99" step="0.01" inputmode="decimal" required>
                        </div>
                        <div class="bulk-field">
                            <label data-label="stock_quantity">Initial stock quantity</label>
                            <input data-field="stock_quantity" type="number" min="0" max="2147483647" step="1" inputmode="numeric" required>
                        </div>
                    </div>
                    <div class="bulk-field bulk-file-field">
                        <label data-label="image">Product image (optional)</label>
                        <input data-field="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    </div>
                </article>
            </template>

            <div class="bulk-actions">
                <button class="bulk-button-secondary" type="button" id="addProductRow">Add Another Product</button>
                <button class="bulk-button" type="submit">Save All Products</button>
            </div>
        </section>
    </form>

    <script>
        (() => {
            const rows = document.getElementById('bulkProductRows');
            const template = document.getElementById('bulkProductTemplate');

            function renumberRows() {
                rows.querySelectorAll('[data-product-row]').forEach((row, index) => {
                    row.querySelector('[data-row-number]').textContent = `Product ${index + 1}`;
                    row.querySelectorAll('[data-field]').forEach((input) => {
                        const field = input.dataset.field;
                        const name = `products[${index}][${field}]`;
                        input.name = name;
                        const label = row.querySelector(`[data-label="${field}"]`);
                        if (label) {
                            const id = `product-${index}-${field}`;
                            input.id = id;
                            label.htmlFor = id;
                        }
                    });
                    row.querySelectorAll('input[name^="products["]').forEach((input) => {
                        if (!input.dataset.field) {
                            const field = input.name.match(/\]\[([^\]]+)\]$/)?.[1];
                            if (field) {
                                input.name = `products[${index}][${field}]`;
                                input.id = `product-${index}-${field}`;
                                const label = row.querySelector(`label[for^="product-"][for$="-${field}"]`);
                                if (label) label.htmlFor = input.id;
                            }
                        }
                    });
                });
            }

            document.getElementById('addProductRow').addEventListener('click', () => {
                if (rows.querySelectorAll('[data-product-row]').length >= 100) {
                    return;
                }
                rows.appendChild(template.content.cloneNode(true));
                renumberRows();
                rows.lastElementChild.querySelector('input').focus();
            });

            rows.addEventListener('click', (event) => {
                const button = event.target.closest('[data-remove-row]');
                if (button) {
                    button.closest('[data-product-row]').remove();
                    renumberRows();
                }
            });

            renumberRows();
        })();
    </script>
@endsection
