@extends('layouts.header')

@section('title', 'Dashboard')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.db {
    padding: 1.75rem;
    font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    background: #F6F7FB;
    min-height: 100vh;
}

/* ── HEADER ── */
.db-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.75rem;
    flex-wrap: wrap;
    gap: 1rem;
}
.db-header-left h1 { font-size: 20px; font-weight: 700; color: #1a1a2e; }
.db-header-left p  { font-size: 13px; color: #888; margin-top: 2px; }

.db-header-right {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.db-search {
    display: flex;
    align-items: center;
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 10px;
    padding: 7px 14px;
    gap: 8px;
}
.db-search input {
    border: none; outline: none;
    font-size: 13px; color: #333;
    background: transparent; width: 160px;
}
.db-search input::placeholder { color: #bbb; }
.db-search i { color: #bbb; font-size: 14px; }

.db-icon-btn {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: #fff;
    border: 1px solid #e8e8e8;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; position: relative;
    color: #555; font-size: 16px;
    text-decoration: none;
}
.db-notif-dot {
    position: absolute; top: 7px; right: 7px;
    width: 7px; height: 7px;
    background: #FF5B5B; border-radius: 50%;
    border: 1.5px solid #fff;
}

/* Avatar dropdown */
.db-avatar-wrap {
    display: flex; align-items: center; gap: 8px;
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 10px;
    padding: 5px 12px 5px 5px;
    cursor: pointer;
    position: relative;
}
.db-avatar {
    width: 30px; height: 30px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; color: #fff;
    background: linear-gradient(135deg, #378ADD, #1c4fa0);
    flex-shrink: 0;
}
.db-avatar-name { font-size: 13px; font-weight: 600; color: #333; }
.db-avatar-wrap > .bi-chevron-down { color: #bbb; font-size: 12px; }

.db-dropdown {
    position: absolute; top: calc(100% + 8px); right: 0;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    box-shadow: 0 8px 28px rgba(0,0,0,.10);
    min-width: 180px;
    padding: 6px 0;
    z-index: 9999;
    display: none;
}
.db-dropdown.show { display: block; }

.db-dropdown a,
.db-dropdown button {
    display: flex; align-items: center; gap: 10px;
    width: 100%; padding: 9px 16px;
    font-size: 13px; font-weight: 500; color: #333;
    background: none; border: none; cursor: pointer;
    text-decoration: none;
    transition: background .15s;
}
.db-dropdown a:hover,
.db-dropdown button:hover { background: #F6F7FB; }

.db-dropdown .dd-divider {
    height: 1px; background: #f0f0f0; margin: 4px 0;
}
.db-dropdown .dd-danger { color: #e53e3e !important; }

/* ── STAT CARDS ── */
.stats-row {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1.25rem;
}
.stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 1.3rem 1.5rem;
    border: 1px solid #ebebeb;
    text-decoration: none; color: inherit;
    transition: box-shadow .2s, transform .2s;
    display: block;
}
.stat-card:hover { box-shadow: 0 6px 22px rgba(0,0,0,.07); transform: translateY(-2px); }
.stat-card.dark  { background: #1a1a2e; border-color: #1a1a2e; color: #fff; }

.sc-top {
    display: flex; align-items: center;
    justify-content: space-between;
    margin-bottom: .75rem;
}
.sc-icon {
    width: 40px; height: 40px; border-radius: 10px;
    background: rgba(255,255,255,.13);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
}
.stat-card:not(.dark) .sc-icon { background: #F0F4FF; color: #378ADD; }
.stat-card.dark .sc-icon { color: #fff; }

.sc-arrow {
    width: 28px; height: 28px; border-radius: 50%;
    border: 1px solid rgba(255,255,255,.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; color: rgba(255,255,255,.7);
}
.stat-card:not(.dark) .sc-arrow { border-color: #e0e0e0; color: #aaa; }

.sc-label { font-size: 12px; color: #aaa; font-weight: 500; letter-spacing: .3px; }
.stat-card.dark .sc-label { color: rgba(255,255,255,.5); }

.sc-value {
    font-size: 28px; font-weight: 700;
    margin: 4px 0 10px; color: #1a1a2e; line-height: 1;
}
.stat-card.dark .sc-value { color: #fff; }

.sc-sub { font-size: 13px; color: #1a1a2e; margin-bottom: 6px; font-weight: 500; }
.stat-card.dark .sc-sub { color: rgba(255,255,255,.7); }

.sc-badges { display: flex; gap: 8px; flex-wrap: wrap; }
.sc-badge {
    font-size: 11px; font-weight: 600;
    padding: 3px 9px; border-radius: 20px;
    display: inline-flex; align-items: center; gap: 3px;
}
.badge-up   { background: rgba(34,197,94,.18); color: #16a34a; }
.badge-down { background: rgba(239,68,68,.15);  color: #dc2626; }
.stat-card.dark .badge-up   { background: rgba(34,197,94,.2);  color: #4ade80; }
.stat-card.dark .badge-down { background: rgba(239,68,68,.2);  color: #fca5a5; }

/* ── BOTTOM GRID ── */
.bottom-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1rem;
    margin-bottom: 1.25rem;
}

/* ── PANEL ── */
.panel {
    background: #fff;
    border: 1px solid #ebebeb;
    border-radius: 16px;
    padding: 1.25rem 1.4rem;
}
.panel-head {
    display: flex; align-items: center;
    justify-content: space-between;
    margin-bottom: 1rem;
    flex-wrap: wrap; gap: 8px;
}
.panel-title { font-size: 14px; font-weight: 700; color: #1a1a2e; }

.panel-controls { display: flex; gap: 8px; align-items: center; }

.ctrl-btn {
    font-size: 12px; color: #555;
    background: #F4F5F8; border: none;
    border-radius: 8px; padding: 5px 11px;
    cursor: pointer;
    display: inline-flex; align-items: center; gap: 5px;
    font-weight: 500; text-decoration: none;
}
.ctrl-btn i { font-size: 11px; }

/* ── CHART ── */
.chart-wrap { position: relative; height: 230px; }

/* ── DONUT ── */
.donut-wrap {
    display: flex; flex-direction: column;
    align-items: center; padding-top: .5rem;
}
.donut-chart-container {
    position: relative; width: 150px; height: 150px;
    margin-bottom: 1.2rem;
}
.donut-center {
    position: absolute; top: 50%; left: 50%;
    transform: translate(-50%,-50%); text-align: center;
}
.donut-center-value { font-size: 18px; font-weight: 700; color: #1a1a2e; }
.donut-center-label { font-size: 11px; color: #aaa; margin-top: 2px; }

.cat-legend { width: 100%; display: flex; flex-direction: column; gap: 8px; }
.cat-legend-item {
    display: flex; align-items: center;
    justify-content: space-between;
    font-size: 13px; color: #444; font-weight: 500;
}
.cat-dot { width: 10px; height: 10px; border-radius: 3px; margin-right: 8px; flex-shrink: 0; }
.cat-left { display: flex; align-items: center; }
.cat-legend-arrow { color: #bbb; font-size: 12px; }

/* ── TOP PRODUCTS TABLE ── */
.full-panel { margin-bottom: 1.25rem; }

.top-table { width: 100%; font-size: 13px; border-collapse: collapse; }
.top-table th {
    font-size: 11px; font-weight: 600; color: #aaa;
    text-transform: uppercase; letter-spacing: .4px;
    padding: 8px 12px; border-bottom: 1px solid #f0f0f0; text-align: left;
}
.top-table td {
    padding: 11px 12px; vertical-align: middle;
    border-bottom: 1px solid #f7f7f7; color: #333;
}
.top-table tr:last-child td { border-bottom: none; }
.top-table tr:hover td { background: #fafbff; }

.rank-badge {
    width: 26px; height: 26px; border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
    background: #f0f0f0; color: #888;
}
.rank-gold   { background: #FAC775; color: #5a3000; }
.rank-silver { background: #E0E4EA; color: #445; }
.rank-bronze { background: #F4C9B0; color: #7a3010; }

.cat-pill {
    background: #EAF3DE; color: #3B6D11;
    font-size: 11px; padding: 3px 10px;
    border-radius: 20px; font-weight: 600;
}
.sell-bar-wrap {
    height: 4px; background: #f0f0f0; border-radius: 3px;
    margin-top: 5px; overflow: hidden; width: 80px;
}
.sell-bar { height: 100%; background: #378ADD; border-radius: 3px; }
.rev-text { color: #16a34a; font-weight: 600; }

/* ── ORDERS GRID ── */
.orders-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1rem;
}
.orders-table { width: 100%; font-size: 13px; border-collapse: collapse; }
.orders-table th {
    font-size: 11px; font-weight: 600; color: #bbb;
    text-transform: uppercase; letter-spacing: .3px;
    padding: 8px 10px; border-bottom: 1px solid #f0f0f0; text-align: left;
}
.orders-table td {
    padding: 10px; vertical-align: middle;
    border-bottom: 1px solid #f7f7f7; color: #333;
}
.orders-table tr:last-child td { border-bottom: none; }
.orders-table tr:hover td { background: #fafbff; }

.status-pill {
    font-size: 11px; font-weight: 600;
    padding: 3px 10px; border-radius: 20px; display: inline-block;
}
.status-completed  { background: #EAF6EE; color: #1a7a3a; }
.status-pending    { background: #FFF4E0; color: #a05a00; }
.status-cancelled  { background: #FFECEC; color: #cc2200; }
.status-processing { background: #EAF0FF; color: #2244cc; }

/* ── MINI STATS ── */
.mini-stat { display: flex; flex-direction: column; gap: 14px; }
.mini-stat-item { display: flex; align-items: center; gap: 12px; text-decoration: none; color: inherit; }
.msi-icon {
    width: 42px; height: 42px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.msi-blue   { background: #E6F1FB; color: #185FA5; }
.msi-green  { background: #EAF3DE; color: #3B6D11; }
.msi-amber  { background: #FAEEDA; color: #854F0B; }
.msi-pink   { background: #FBEAF0; color: #993556; }
.msi-purple { background: #F0EEFF; color: #6b48ff; }
.msi-label  { font-size: 11px; color: #999; margin-bottom: 2px; }
.msi-value  { font-size: 17px; font-weight: 700; color: #1a1a2e; }

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
    .stats-row   { grid-template-columns: 1fr 1fr; }
    .bottom-grid { grid-template-columns: 1fr; }
    .orders-grid { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
    .stats-row { grid-template-columns: 1fr; }
    .db { padding: 1rem; }
    .db-search { display: none; }
}
</style>

<div class="db">

    {{-- ── HEADER ── --}}
    <div class="db-header">
        <div class="db-header-left">
            <h1>Welcome back, {{ Auth::user()->name ?? 'Admin' }} 👋</h1>
            <p>Here are today's stats from your online store!</p>
        </div>

        <div class="db-header-right">
            {{-- Search --}}
            {{-- <div class="db-search">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search...">
            </div> --}}

            {{-- Bell --}}
            {{-- <a href="#" class="db-icon-btn">
                <i class="bi bi-bell"></i>
                @if(($pendingOrders ?? 0) > 0)
                    <span class="db-notif-dot"></span>
                @endif
            </a> --}}

            {{-- Avatar + Custom Dropdown --}}
            <div class="db-avatar-wrap" id="avatarWrap">
                <div class="db-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <span class="db-avatar-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                <i class="bi bi-chevron-down"></i>

                <div class="db-dropdown" id="avatarDropdown">
                    <a href="{{ route('profile.edit') }}">
                        <i class="bi bi-person-circle"></i> Profile
                    </a>
                    <a href="{{ route('profile.edit') }}">
                        <i class="bi bi-gear"></i> Settings
                    </a>
                    <div class="dd-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="dd-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ── STAT CARDS ── --}}
    <div class="stats-row">

        {{-- Total Sales dark card --}}
        <a href="{{ route('orders.index') }}" class="stat-card dark">
            <div class="sc-top">
                <div class="sc-icon"><i class="bi bi-bag-check-fill"></i></div>
                <div class="sc-arrow"><i class="bi bi-chevron-right"></i></div>
            </div>
            <p class="sc-label">Total Sales</p>
            <p class="sc-sub">{{ $totalOrders ?? 0 }} Orders</p>
            <h2 class="sc-value">₹{{ number_format($totalRevenue ?? 0, 2) }}</h2>
            <div class="sc-badges">
                @php $salesGrowth = $salesGrowthPercent ?? 0; $orderGrowth = $orderGrowthCount ?? 0; @endphp
                <span class="sc-badge {{ $salesGrowth >= 0 ? 'badge-up' : 'badge-down' }}">
                    <i class="bi bi-arrow-{{ $salesGrowth >= 0 ? 'up' : 'down' }}-right"></i>
                    {{ abs($salesGrowth) }}%
                </span>
                <span class="sc-badge {{ $orderGrowth >= 0 ? 'badge-up' : 'badge-down' }}">
                    <i class="bi bi-arrow-{{ $orderGrowth >= 0 ? 'up' : 'down' }}-right"></i>
                    {{ $orderGrowth >= 0 ? '+' : '' }}{{ $orderGrowth }} this week
                </span>
            </div>
        </a>

        {{-- Total Users --}}
        <a href="{{ route('users.index') }}" class="stat-card">
            <div class="sc-top">
                <div class="sc-icon"><i class="bi bi-people-fill"></i></div>
                <div class="sc-arrow"><i class="bi bi-chevron-right"></i></div>
            </div>
            <p class="sc-label">Total Users</p>
            <h2 class="sc-value">{{ number_format($totalUsers ?? 0) }}</h2>
            <div class="sc-badges">
                <span class="sc-badge badge-up">
                    <i class="bi bi-arrow-up-right"></i> +{{ $userGrowthPercent ?? 0 }}%
                </span>
                <span class="sc-badge" style="background:#EAF3DE;color:#3B6D11;">
                    +{{ $newUsersThisWeek ?? 0 }} this week
                </span>
            </div>
        </a>

        {{-- Pending Orders --}}
        <a href="{{ route('orders.index') }}" class="stat-card">
            <div class="sc-top">
                <div class="sc-icon" style="background:#FFF0F0;color:#e53e3e;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="sc-arrow"><i class="bi bi-chevron-right"></i></div>
            </div>
            <p class="sc-label">Pending Orders</p>
            <h2 class="sc-value">{{ $pendingOrders ?? 0 }}</h2>
            <div class="sc-badges">
                <span class="sc-badge badge-down">
                    <i class="bi bi-arrow-down-right"></i>
                    {{ $cancelledOrders ?? 0 }} Disputed
                </span>
            </div>
        </a>

    </div>

    {{-- ── CHART + DONUT ── --}}
    <div class="bottom-grid">

        <div class="panel">
            <div class="panel-head">
                <h6 class="panel-title">
                    <i class="bi bi-graph-up me-2" style="color:#378ADD;"></i>Sales Performance
                </h6>
                <div class="panel-controls">
                   <a href="{{ route('dashboard.export', request()->only('days')) }}" class="ctrl-btn">
    <i class="bi bi-download"></i> Export data
</a>
                   <div class="dropdown">
    <button class="ctrl-btn dropdown-toggle" data-bs-toggle="dropdown">
        Last {{ request('days', 14) }} Days <i class="bi bi-chevron-down"></i>
    </button>

    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="?days=7">Last 7 Days</a></li>
        <li><a class="dropdown-item" href="?days=14">Last 14 Days</a></li>
        <li><a class="dropdown-item" href="?days=30">Last 30 Days</a></li>
    </ul>
</div>
                </div>
            </div>
            <div class="chart-wrap">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <h6 class="panel-title">Top Categories</h6>
            </div>
            <div class="donut-wrap">
                <div class="donut-chart-container">
                    <canvas id="donutChart"></canvas>
                    <div class="donut-center">
                        <div class="donut-center-value">
                            ₹{{ number_format(($topCategories->sum('total_revenue') ?? 0) / 1000, 1) }}k
                        </div>
                        <div class="donut-center-label">Total</div>
                    </div>
                </div>
                <div class="cat-legend">
                    @php $catColors = ['#1a1a2e','#555','#aaa','#ddd','#378ADD']; @endphp
                    @forelse($topCategories ?? [] as $i => $cat)
                    <div class="cat-legend-item">
                        <div class="cat-left">
                            <div class="cat-dot" style="background:{{ $catColors[$i % count($catColors)] }};"></div>
                            {{ $cat->name ?? 'N/A' }}
                        </div>
                        <i class="bi bi-chevron-right cat-legend-arrow"></i>
                    </div>
                    @empty
                    <div class="cat-legend-item" style="color:#bbb;">No categories yet</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- ── TOP 5 PRODUCTS ── --}}
    <div class="panel full-panel">
        <div class="panel-head">
            <h6 class="panel-title">
                <i class="bi bi-trophy-fill me-2" style="color:#FAC775;"></i>Top 5 Best Selling Products
            </h6>
            <a href="{{ route('products.index') }}" class="ctrl-btn">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="top-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Sold</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                @if(!empty($topProducts) && count($topProducts))
                    @php $maxSold = $topProducts->first()->total_sold ?? 1; @endphp
                    @foreach($topProducts as $index => $product)
                    <tr>
                        <td>
                            <span class="rank-badge {{ $index === 0 ? 'rank-gold' : ($index === 1 ? 'rank-silver' : ($index === 2 ? 'rank-bronze' : '')) }}">
                                {{ $index + 1 }}
                            </span>
                        </td>
                        <td style="font-weight:600;">{{ $product->name ?? 'N/A' }}</td>
                        <td><span class="cat-pill">{{ optional($product->category)->name ?? 'N/A' }}</span></td>
                        <td>
                            <span style="font-weight:600;">{{ $product->total_sold ?? 0 }}</span>
                            <div class="sell-bar-wrap">
                                <div class="sell-bar" style="width:{{ $maxSold > 0 ? (($product->total_sold / $maxSold) * 100) : 0 }}%"></div>
                            </div>
                        </td>
                        <td class="rev-text">₹{{ number_format($product->total_revenue ?? 0, 0) }}</td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" style="text-align:center;color:#ccc;padding:2rem 0;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            No top products found
                        </td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>

   

{{-- Charts --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
/* ── DATA ── */
const salesLabels = @json($monthlySalesLabels ?? []);
const salesData   = @json($monthlySalesData   ?? []);
const costsData   = @json($monthlyCostsData   ?? []);
const donutLabels = @json($topCategories->pluck('name')          ?? []);
const donutValues = @json($topCategories->pluck('total_revenue') ?? []);

/* ── LINE CHART ── */
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: salesLabels,
        datasets: [
            {
                label: 'Earnings',
                data: salesData,
                borderColor: '#1a1a2e',
                backgroundColor: 'rgba(26,26,46,0.07)',
                borderWidth: 2.5, tension: 0.45,
                fill: true,
                pointRadius: 4, pointBackgroundColor: '#1a1a2e', pointHoverRadius: 6,
            },
            {
                label: 'Costs',
                data: costsData.length ? costsData : salesData.map(v => +(v * 0.4).toFixed(2)),
                borderColor: '#ccc',
                backgroundColor: 'transparent',
                borderWidth: 2, tension: 0.45,
                fill: false,
                pointRadius: 3, pointBackgroundColor: '#ccc', pointHoverRadius: 5,
                borderDash: [5,4],
            }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: {
                display: true, position: 'top', align: 'end',
                labels: { font:{size:11}, color:'#888', boxWidth:12, boxHeight:2, usePointStyle:true, pointStyle:'line' }
            },
            tooltip: {
                backgroundColor:'#1a1a2e', titleColor:'#fff', bodyColor:'#ccc',
                padding:10, cornerRadius:8,
                callbacks: { label: ctx => ' ₹' + ctx.parsed.y.toLocaleString('en-IN') }
            }
        },
        scales: {
            x: { grid:{color:'rgba(0,0,0,0.04)'}, ticks:{font:{size:11},color:'#bbb'} },
            y: {
                grid:{color:'rgba(0,0,0,0.04)'},
                ticks:{ font:{size:11}, color:'#bbb', callback: v => '₹'+(v>=1000?(v/1000).toFixed(0)+'k':v) },
                beginAtZero: true
            }
        }
    }
});

/* ── DONUT CHART ── */
const donutColors = ['#1a1a2e','#555','#aaa','#ddd','#378ADD'];
new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: donutLabels.length ? donutLabels : ['No Data'],
        datasets: [{
            data: donutValues.length ? donutValues : [1],
            backgroundColor: donutValues.length ? donutColors : ['#eee'],
            borderWidth: 0, hoverOffset: 6,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, cutout: '72%',
        plugins: {
            legend: { display: false },
            tooltip: {
                enabled: donutValues.length > 0,
                backgroundColor:'#1a1a2e', titleColor:'#fff', bodyColor:'#ccc', cornerRadius:8,
                callbacks: { label: ctx => ' ₹' + ctx.parsed.toLocaleString('en-IN') }
            }
        }
    }
});

/* ── AVATAR DROPDOWN TOGGLE ── */
(function () {
    const wrap = document.getElementById('avatarWrap');
    const drop = document.getElementById('avatarDropdown');
    if (!wrap || !drop) return;

    wrap.addEventListener('click', function (e) {
        e.stopPropagation();
        drop.classList.toggle('show');
    });

    document.addEventListener('click', function () {
        drop.classList.remove('show');
    });
})();
</script>


@endsection
