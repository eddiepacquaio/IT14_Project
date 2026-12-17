@extends('inventory.layout')

@section('title', 'Stock History')

@section('content')
@php
    $types = [
        'add'     => ['Added',    'green',  'fa-plus'],
        'restock' => ['Restock',  'green',  'fa-boxes-stacked'],
        'import'  => ['Import',   'gray',   'fa-file-import'],
        'sale'    => ['Sale',     'orange', 'fa-cart-shopping'],
        'adjust'  => ['Adjusted', 'gray',   'fa-sliders'],
    ];
@endphp

<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2><i class="fas fa-clock-rotate-left"></i> Stock History</h2>
            <p>Every stock change recorded in your inventory.</p>
        </div>

        <form method="GET" action="{{ route('history.index') }}" style="display:flex;gap:10px;flex-wrap:wrap">
            <input type="text" name="search" class="input" style="width:220px" placeholder="Search product..." value="{{ request('search') }}">
            <select name="type" class="input" style="width:150px" onchange="this.form.submit()">
                <option value="">All types</option>
                @foreach($types as $key => $t)
                    <option value="{{ $key }}" @selected(request('type') === $key)>{{ $t[0] }}</option>
                @endforeach
            </select>
            <button class="btn btn-dark btn-sm" type="submit"><i class="fas fa-search"></i> Filter</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table class="data">
            <thead>
                <tr><th>Date</th><th>Product</th><th>Type</th><th>Change</th><th>Before</th><th>After</th><th>Note</th></tr>
            </thead>
            <tbody>
                @forelse($movements as $m)
                    @php $t = $types[$m->type] ?? [ucfirst($m->type), 'gray', 'fa-circle']; $q = (float) $m->quantity; @endphp
                    <tr>
                        <td style="white-space:nowrap">{{ $m->created_at->format('M d, Y') }}<br><span class="muted" style="font-size:9px">{{ $m->created_at->format('h:i A') }}</span></td>
                        <td><strong style="color:var(--navy)">{{ $m->product->name ?? 'Deleted product' }}</strong></td>
                        <td><span class="pill {{ $t[1] }}"><i class="fas {{ $t[2] }}"></i> {{ $t[0] }}</span></td>
                        <td><strong style="color:{{ $q >= 0 ? 'var(--green)' : 'var(--red)' }}">{{ $q >= 0 ? '+' : '' }}{{ rtrim(rtrim(number_format($q, 2), '0'), '.') }}</strong></td>
                        <td>{{ rtrim(rtrim(number_format((float) $m->stock_before, 2), '0'), '.') }}</td>
                        <td><strong>{{ rtrim(rtrim(number_format((float) $m->stock_after, 2), '0'), '.') }}</strong></td>
                        <td class="muted">{{ $m->note ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty"><i class="fas fa-clock-rotate-left" style="font-size:26px;color:#d6c48f;display:block;margin-bottom:10px"></i>No stock movements yet.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($movements->hasPages())
        <div class="panel-footer">{{ $movements->links() }}</div>
    @endif
</section>

<style>
/* table-align */
table th, table td{text-align:left!important;vertical-align:middle!important;padding-left:18px!important;padding-right:18px!important}
table th > *, table td > *{text-align:left!important;justify-content:flex-start!important;margin-left:0!important;margin-right:0!important}
</style>
@endsection
