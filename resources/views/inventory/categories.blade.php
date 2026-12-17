@extends('inventory.layout')

@section('title', 'Manage Categories')

@section('content')
<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2><i class="fas fa-tags"></i> Manage Categories</h2>
            <p>Rename a category or merge it into another. Changes apply to every product in it.</p>
        </div>
    </div>

    <div class="panel-body" style="border-bottom:1px solid var(--border)">
        <form action="{{ route('categories.assign') }}" method="POST" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
            @csrf
            <div class="field" style="min-width:240px">
                <label>Move all "Uncategorized" products to</label>
                <input type="text" name="to" list="catlist" placeholder="Category name" required>
            </div>
            <button class="btn btn-dark" type="submit"><i class="fas fa-arrow-right"></i> Apply</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table class="data">
            <thead><tr><th>Category</th><th>Products</th><th style="width:360px">Rename / Merge into</th><th style="width:90px">Delete</th></tr></thead>
            <tbody>
                @forelse($categories as $c)
                    <tr>
                        <td><span class="pill gray"><i class="fas fa-tag"></i> {{ $c->category ?: 'Uncategorized' }}</span></td>
                        <td><strong>{{ $c->total }}</strong></td>
                        <td>
                            @if($c->category)
                                <form action="{{ route('categories.rename') }}" method="POST" style="display:flex;gap:8px">
                                    @csrf
                                    <input type="hidden" name="from" value="{{ $c->category }}">
                                    <input type="text" name="to" list="catlist" placeholder="New name" required>
                                    <button class="btn btn-primary btn-sm" type="submit">Save</button>
                                </form>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($c->category)
                                <form action="{{ route('categories.delete') }}" method="POST"
                                      onsubmit="return confirm('Remove this category? Its products become Uncategorized.');">
                                    @csrf
                                    <input type="hidden" name="category" value="{{ $c->category }}">
                                    <button class="btn btn-danger btn-sm" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty">No categories yet. Set a category on your products first.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <datalist id="catlist">
        @foreach($categories as $c)
            @if($c->category)<option value="{{ $c->category }}">@endif
        @endforeach
    </datalist>
</section>

<style>
/* table-align */
table th, table td{text-align:left!important;vertical-align:middle!important;padding-left:18px!important;padding-right:18px!important}
table th > *, table td > *{text-align:left!important;justify-content:flex-start!important;margin-left:0!important;margin-right:0!important}
</style>
@endsection
