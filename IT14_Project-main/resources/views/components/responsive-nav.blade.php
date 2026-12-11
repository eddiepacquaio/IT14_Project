@props(['audience' => 'store'])

@php
    $isDebtor = $audience === 'debtor';
    $primaryLinks = $isDebtor
        ? [
            ['label' => 'Home', 'route' => 'debtor.dashboard', 'icon' => 'home'],
            ['label' => 'Debts', 'route' => 'debtor.debts', 'icon' => 'people'],
            ['label' => 'Transactions', 'route' => 'debtor.transactions', 'icon' => 'cart'],
            ['label' => 'Payments', 'route' => 'debtor.payment-history', 'icon' => 'box'],
        ]
        : [
            ['label' => 'Home', 'route' => 'dashboard', 'icon' => 'home'],
            ['label' => 'Debtors', 'route' => 'debtors.index', 'icon' => 'people'],
            ['label' => 'Sell', 'route' => 'sell.index', 'icon' => 'cart'],
            ['label' => 'Inventory', 'route' => 'inventory.index', 'icon' => 'box'],
        ];
@endphp

<div class="responsive-navigation responsive-navigation--{{ $audience }}">
    <header class="responsive-tablet-bar flex items-center justify-between gap-3">
        <a class="responsive-brand flex items-center gap-2 font-semibold" href="{{ route($isDebtor ? 'debtor.dashboard' : 'dashboard') }}">
            <span class="responsive-brand-mark" aria-hidden="true">T</span>
            <span>Track&amp;Tally</span>
        </a>
        <nav class="responsive-primary-links flex items-center gap-1" aria-label="Primary navigation">
            @foreach ($primaryLinks as $link)
                <a href="{{ route($link['route']) }}"
                    @class(['is-active' => request()->routeIs($link['route'])])
                    @if (request()->routeIs($link['route'])) aria-current="page" @endif>
                    <span aria-hidden="true">{{ $link['label'] === 'Home' ? '⌂' : ($link['label'] === 'Debtors' || $link['label'] === 'Debts' ? '♙' : ($link['label'] === 'Sell' || $link['label'] === 'Transactions' ? '▣' : '▦')) }}</span>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>
        <details class="responsive-more responsive-more--tablet">
            <summary aria-label="Open more pages">More</summary>
            <div class="responsive-more-menu">
                @if ($isDebtor)
                    <a href="{{ route('debtor.notifications') }}">Notifications</a>
                    <a href="{{ route('debtor.profile') }}">Profile</a>
                    <form method="POST" action="{{ route('debtor.logout') }}">@csrf<button type="submit">Log out</button></form>
                @else
                    <a href="{{ route('reports.index') }}">Reports</a>
                    <a href="{{ route('receipt.index') }}">Receipt Scanner</a>
                    <a href="{{ route('profile.index') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form>
                @endif
            </div>
        </details>
    </header>

    <nav class="responsive-mobile-bar fixed bottom-0 flex items-stretch justify-around" aria-label="Mobile navigation">
        @foreach ($primaryLinks as $link)
            <a href="{{ route($link['route']) }}"
                @class(['is-active' => request()->routeIs($link['route'])])
                @if (request()->routeIs($link['route'])) aria-current="page" @endif>
                <span class="responsive-nav-icon" aria-hidden="true">{{ $link['label'] === 'Home' ? '⌂' : ($link['label'] === 'Debtors' || $link['label'] === 'Debts' ? '♙' : ($link['label'] === 'Sell' || $link['label'] === 'Transactions' ? '▣' : '▦')) }}</span>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
        <details class="responsive-more responsive-more--mobile">
            <summary>
                <span class="responsive-nav-icon" aria-hidden="true">···</span>
                <span>More</span>
            </summary>
            <div class="responsive-more-menu">
                @if ($isDebtor)
                    <a href="{{ route('debtor.notifications') }}">Notifications</a>
                    <a href="{{ route('debtor.profile') }}">Profile</a>
                    <form method="POST" action="{{ route('debtor.logout') }}">@csrf<button type="submit">Log out</button></form>
                @else
                    <a href="{{ route('reports.index') }}">Reports</a>
                    <a href="{{ route('receipt.index') }}">Receipt Scanner</a>
                    <a href="{{ route('profile.index') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form>
                @endif
            </div>
        </details>
    </nav>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('table').forEach((table) => {
            const headings = Array.from(table.querySelectorAll('thead th'))
                .map((heading) => heading.textContent.trim());

            if (headings.length === 0) {
                return;
            }

            table.classList.add('responsive-data-table');
            table.querySelectorAll('tbody tr').forEach((row) => {
                Array.from(row.cells).forEach((cell, index) => {
                    if (cell.colSpan === 1 && headings[index]) {
                        cell.dataset.label = headings[index];
                    }
                });
            });
        });
    });
</script>
