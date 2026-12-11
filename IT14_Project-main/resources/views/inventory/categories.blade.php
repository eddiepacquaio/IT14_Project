@extends('layouts.inventory-bulk')

@section('title', 'Product Categories')
@section('page_heading', 'Product Categories')
@section('page_description', 'Organize your products with categories that fit your store.')

@section('content')
    <style>
        .category-create-grid {
            align-items: end;
            display: grid;
            gap: 14px;
            grid-template-columns: minmax(0, 1.3fr) minmax(160px, .8fr);
        }

        .category-create-grid .category-photo-field {
            grid-column: 1;
        }

        .category-create-grid > .bulk-button {
            grid-column: 2;
            justify-self: end;
            min-width: 144px;
        }

        .category-list-tools {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .category-search {
            display: flex;
            flex: 1 1 240px;
            gap: 8px;
            max-width: 460px;
        }

        .category-search input {
            flex: 1 1 auto;
            min-width: 0;
        }

        .category-search button {
            flex: 0 0 auto;
        }

        .category-grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));
        }

        .category-card {
            background: #fff;
            border: 1px solid var(--bulk-border);
            border-radius: 14px;
            box-shadow: 0 4px 14px rgb(23 43 77 / 4%);
            min-width: 0;
            padding: 16px;
            transition: border-color .15s, box-shadow .15s;
        }

        .category-card:hover {
            border-color: #cbd4df;
            box-shadow: 0 8px 22px rgb(23 43 77 / 8%);
        }

        .category-card-heading {
            align-items: center;
            display: flex;
            gap: 12px;
            min-height: 48px;
        }

        .category-icon {
            align-items: center;
            background: color-mix(in srgb, var(--category-color) 13%, white);
            border-radius: 12px;
            color: var(--category-color);
            display: inline-flex;
            flex: 0 0 44px;
            height: 44px;
            justify-content: center;
            width: 44px;
        }

        .category-photo {
            border-radius: 12px;
            flex: 0 0 44px;
            height: 44px;
            object-fit: cover;
            width: 44px;
        }

        .category-card-heading strong {
            color: var(--bulk-navy);
            display: block;
            font-size: 15px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .category-card-heading small {
            background: #f1f4f7;
            border-radius: 999px;
            color: #536174;
            display: inline-flex;
            font-size: 12px;
            font-weight: 700;
            margin-top: 6px;
            padding: 4px 9px;
        }

        .category-edit {
            border-top: 1px solid var(--bulk-border);
            margin-top: 14px;
            padding-top: 12px;
        }

        .category-edit summary {
            align-items: center;
            color: var(--bulk-navy);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            font-weight: 700;
            min-height: 36px;
            padding: 8px 0;
            list-style: none;
        }

        .category-edit summary::-webkit-details-marker {
            display: none;
        }

        .category-edit summary::after {
            align-items: center;
            background: #f1f4f7;
            border-radius: 50%;
            color: var(--bulk-navy);
            content: '+';
            display: inline-flex;
            font-size: 18px;
            height: 28px;
            justify-content: center;
            width: 28px;
        }

        .category-edit[open] summary::after {
            content: '−';
        }

        .category-edit[open] {
            background: #f8fafc;
            border: 1px solid var(--bulk-border);
            border-radius: 10px;
            padding: 4px 12px 12px;
        }

        .category-edit-grid {
            align-items: start;
            display: grid;
            gap: 12px;
            grid-template-columns: minmax(0, 1.2fr) minmax(0, .8fr);
        }

        .category-edit-grid .bulk-field {
            min-width: 0;
        }

        .category-edit-grid .category-photo-field {
            grid-column: 1 / -1;
        }

        .category-photo-input {
            background: #fff !important;
            cursor: pointer;
            max-width: 100%;
            min-height: 46px !important;
            overflow: hidden;
            padding: 6px !important;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .category-photo-input::file-selector-button {
            background: #edf2f7;
            border: 0;
            border-radius: 6px;
            color: var(--bulk-navy);
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            margin-right: 10px;
            min-height: 32px;
            padding: 5px 10px;
        }

        .category-current-photo {
            align-items: center;
            display: flex;
            gap: 10px;
            margin: 10px 0;
        }

        .category-current-photo img {
            border: 1px solid var(--bulk-border);
            border-radius: 8px;
            height: 52px;
            object-fit: cover;
            width: 52px;
        }

        .category-remove-photo {
            align-items: center;
            color: var(--bulk-muted);
            display: inline-flex;
            font-size: 13px;
            gap: 8px;
            min-height: 40px;
        }

        .category-card-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .category-card-actions form {
            margin: 0;
        }

        .category-card-actions .bulk-button-danger {
            min-height: 42px;
        }

        .category-delete-note {
            color: var(--bulk-muted);
            font-size: 12px;
        }

        .category-empty {
            background: #f7f8fa;
            border-radius: 12px;
            color: var(--bulk-muted);
            padding: 24px;
            text-align: center;
        }

        @media (max-width: 600px) {
            .category-create-grid,
            .category-edit-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .category-create-grid .category-photo-field,
            .category-create-grid > .bulk-button,
            .category-edit-grid .category-photo-field {
                grid-column: 1;
            }

            .category-create-grid .bulk-button,
            .category-edit-grid .bulk-button {
                width: 100%;
            }

            .category-create-grid > .bulk-button {
                justify-self: stretch;
            }

            .category-list-tools {
                align-items: stretch;
            }

            .category-list-tools > div {
                width: 100%;
            }

            .category-search {
                flex-basis: 100%;
                max-width: none;
            }

            .category-photo-input {
                max-width: 100%;
            }
        }
    </style>

    <section class="bulk-card">
        <h2>Add a category</h2>
        <p class="bulk-help">Choose a clear name and icon. Add a photo to make the category easy to recognize; categories without photos use their icon.</p>

        <form action="{{ route('inventory.categories.store') }}" method="POST" enctype="multipart/form-data" class="category-create-grid">
            @csrf
            <div class="bulk-field">
                <label for="new-category-name">Category name</label>
                <input id="new-category-name" name="name" value="{{ old('name') }}" maxlength="255" required>
            </div>
            <div class="bulk-field">
                <label for="new-category-icon">Icon</label>
                <select id="new-category-icon" name="icon" required>
                    @foreach ($iconOptions as $key => $icon)
                        <option value="{{ $key }}" @selected(old('icon', 'tag') === $key)>{{ $icon['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="bulk-field category-photo-field">
                <label for="new-category-photo">Category photo (optional)</label>
                <input class="category-photo-input" id="new-category-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
            </div>
            <button class="bulk-button" type="submit">Add Category</button>
        </form>
    </section>

    <section class="bulk-card">
        <div class="category-list-tools">
            <div>
                <h2>Your categories ({{ $categories->count() }})</h2>
                <p class="bulk-help">Categories with products must be emptied before they can be deleted.</p>
            </div>
            <form action="{{ route('inventory.categories.index') }}" method="GET" class="category-search">
                <input name="search" value="{{ $search }}" placeholder="Search categories" aria-label="Search categories">
                <button class="bulk-button-secondary" type="submit">Search</button>
            </form>
        </div>

        @if ($categories->isEmpty())
            <div class="category-empty">No categories match your search.</div>
        @else
            <div class="category-grid">
                @foreach ($categories as $category)
                    @php($icon = $iconOptions[$category->icon] ?? $iconOptions['tag'])
                    <article class="category-card" style="--category-color: {{ $category->color }}">
                        <div class="category-card-heading">
                            @if ($category->image_path)
                                <img class="category-photo" src="{{ asset('storage/'.$category->image_path) }}" alt="{{ $category->name }}">
                            @else
                                <span class="category-icon" aria-hidden="true">
                                    <i class="{{ $icon['class'] }}"></i>
                                </span>
                            @endif
                            <div>
                                <strong>{{ $category->name }}</strong>
                                <small>{{ $category->product_count }} {{ \Illuminate\Support\Str::plural('product', $category->product_count) }}</small>
                            </div>
                        </div>

                        <details class="category-edit">
                            <summary>Edit category</summary>
                            <form action="{{ route('inventory.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="category-edit-grid">
                                    <div class="bulk-field">
                                        <label for="category-{{ $category->id }}-name">Name</label>
                                        <input id="category-{{ $category->id }}-name" name="name" value="{{ $category->name }}" maxlength="255" required>
                                    </div>
                                    <div class="bulk-field">
                                        <label for="category-{{ $category->id }}-icon">Icon</label>
                                        <select id="category-{{ $category->id }}-icon" name="icon" required>
                                            @foreach ($iconOptions as $key => $option)
                                                <option value="{{ $key }}" @selected($category->icon === $key)>{{ $option['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="bulk-field category-photo-field">
                                        <label for="category-{{ $category->id }}-photo">Replace photo</label>
                                        <input class="category-photo-input" id="category-{{ $category->id }}-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
                                    </div>
                                </div>
                                @if ($category->image_path)
                                    <div class="category-current-photo">
                                        <img src="{{ asset('storage/'.$category->image_path) }}" alt="Current {{ $category->name }} photo">
                                        <label class="category-remove-photo">
                                            <input type="checkbox" name="remove_image" value="1">
                                            Remove current photo
                                        </label>
                                    </div>
                                @endif
                                <div class="category-card-actions">
                                    <button class="bulk-button" type="submit">Save Changes</button>
                                </div>
                            </form>
                        </details>

                        <div class="category-card-actions">
                            @if ((int) $category->product_count === 0)
                                <form action="{{ route('inventory.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bulk-button-danger" type="submit">Delete</button>
                                </form>
                            @else
                                <span class="category-delete-note">Reassign products before deleting.</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
