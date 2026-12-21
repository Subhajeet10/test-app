@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .hero{
        display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:16px;
        background:linear-gradient(120deg,#6c63ff 0%,#8f7bff 55%,#b79cff 100%);
        color:#fff; border-radius:16px; padding:28px 32px; margin-bottom:24px;
    }
    .hero h2{margin:0 0 4px; font-size:26px; font-weight:700;}
    .hero p{margin:0; opacity:.9;}
    .hero-date{background:rgba(255,255,255,.18); padding:10px 16px; border-radius:12px; font-weight:500;}

    .stat-grid{display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; margin-bottom:24px;}
    .stat{
        display:flex; align-items:center; gap:16px; text-decoration:none; color:inherit;
        background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:20px;
        transition:transform .15s ease, box-shadow .15s ease;
    }
    a.stat:hover{transform:translateY(-3px); box-shadow:0 8px 22px rgba(108,99,255,.14); color:inherit;}
    .stat-icon{width:52px; height:52px; border-radius:14px; display:grid; place-items:center; flex:none;}
    .stat-icon svg{width:26px; height:26px;}
    .stat-label{font-size:13px; color:#6b7280; margin:0;}
    .stat-value{font-size:28px; font-weight:700; line-height:1.15; margin:2px 0 0;}
    .stat-sub{font-size:12px; color:#6b7280; margin:2px 0 0;}
    .c-violet{background:#efedff; color:#6c63ff;}
    .c-green{background:#e3f6ec; color:#1a9d5c;}
    .c-orange{background:#fff1e0; color:#e8870e;}
    .c-blue{background:#e4f1ff; color:#2b7de9;}
    .stat.soon{border-style:dashed; background:#fafafe;}

    .grid-3{display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:18px; margin-bottom:24px;}
    .grid-2{display:grid; grid-template-columns:repeat(auto-fit,minmax(340px,1fr)); gap:18px; margin-bottom:24px;}
    .card-box{background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:22px; min-width:0;}
    .card-head{display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;}
    .card-head h3{font-size:17px; font-weight:700; margin:0;}
    .card-head a{font-size:13px; color:#6c63ff; text-decoration:none; font-weight:600;}
    .chart-box{position:relative; height:260px;}

    .mini-table{width:100%; border-collapse:collapse; font-size:14px;}
    .mini-table th{color:#6b7280; font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:.04em; padding:8px 6px; text-align:left;}
    .mini-table td{padding:11px 6px; border-top:1px solid #f0f1f4;}
    .pill{display:inline-block; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600;}
    .pill.active{background:#e3f6ec; color:#1a9d5c;}
    .pill.deactive{background:#fde8e8; color:#d92d20;}

    .feed{list-style:none; margin:0; padding:0;}
    .feed li{display:flex; gap:12px; padding:11px 0; border-top:1px solid #f0f1f4; align-items:flex-start;}
    .feed li:first-child{border-top:0;}
    .dot{width:10px; height:10px; border-radius:50%; margin-top:6px; flex:none; background:#9ca3af;}
    .dot.created{background:#1a9d5c;} .dot.updated{background:#2b7de9;} .dot.deleted{background:#e5484d;}
    .dot.login,.dot.logout{background:#111827;} .dot.no_change{background:#e8870e;}
    .feed-text{margin:0; font-size:14px;}
    .feed-time{margin:0; font-size:12px; color:#9ca3af;}
    .empty{color:#9ca3af; text-align:center; padding:24px 0; margin:0;}
</style>
@endpush

@section('content')

    <div class="hero">
        <div>
            <h2>Welcome back, {{ $userName }}</h2>
            <p>Here is what is happening in your store today.</p>
        </div>
        <div class="hero-date">{{ now()->format('l, d F Y') }}</div>
    </div>

    <div class="stat-grid">
        <a class="stat" href="{{ url('/admin/products/products-list') }}">
            <span class="stat-icon c-violet">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg>
            </span>
            <span>
                <p class="stat-label">Total products</p>
                <p class="stat-value">{{ number_format($stats['products']) }}</p>
                <p class="stat-sub">{{ $stats['products_active'] }} active, {{ $stats['products_inactive'] }} deactive</p>
            </span>
        </a>

        <a class="stat" href="{{ url('/admin/customers/customers-list') }}">
            <span class="stat-icon c-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.5a3.5 3.5 0 010 7"/><path d="M18 14.3c2 .7 3.5 2.6 3.5 5.7"/></svg>
            </span>
            <span>
                <p class="stat-label">Customers</p>
                <p class="stat-value">{{ number_format($stats['customers']) }}</p>
                <p class="stat-sub">{{ $stats['active'] }} active, {{ $stats['inactive'] }} deactive</p>
            </span>
        </a>

        <a class="stat" href="{{ url('/admin/users') }}">
            <span class="stat-icon c-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
            </span>
            <span>
                <p class="stat-label">Admin users</p>
                <p class="stat-value">{{ number_format($stats['admins']) }}</p>
                <p class="stat-sub">{{ $stats['super_admins'] }} super, {{ $stats['common_admins'] }} common</p>
            </span>
        </a>

        <a class="stat" href="{{ url('/admin/activity-logs') }}">
            <span class="stat-icon c-orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg>
            </span>
            <span>
                <p class="stat-label">Activity today</p>
                <p class="stat-value">{{ number_format($stats['today']) }}</p>
                <p class="stat-sub">Actions by admins</p>
            </span>
        </a>

        <a class="stat" href="{{ url('/admin/customers/customers-list') }}">
            <span class="stat-icon c-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="8" r="3.5"/><path d="M3 20c0-3.6 3-6 7-6s7 2.4 7 6"/><path d="M19 8v6M16 11h6"/></svg>
            </span>
            <span>
                <p class="stat-label">New customers</p>
                <p class="stat-value">{{ number_format($stats['new_this_month']) }}</p>
                <p class="stat-sub">Joined this month</p>
            </span>
        </a>

        <a class="stat" href="{{ url('/admin/products/products-list') }}">
            <span class="stat-icon c-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 6.5c0-1.9-2.2-3-5-3s-5 1.1-5 3 2 2.8 5 3.5 5 1.6 5 3.5-2.2 3-5 3-5-1.1-5-3"/></svg>
            </span>
            <span>
                <p class="stat-label">Average price</p>
                <p class="stat-value">{{ number_format($stats['avg_price'], 2) }}</p>
                <p class="stat-sub">Across all products</p>
            </span>
        </a>

        <div class="stat soon">
            <span class="stat-icon c-violet">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6L5 3H2"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg>
            </span>
            <span>
                <p class="stat-label">Orders and revenue</p>
                <p class="stat-value">Soon</p>
                <p class="stat-sub">Appears once Orders is built</p>
            </span>
        </div>
    </div>

    <div class="grid-2">
        <div class="card-box">
            <div class="card-head"><h3>Admin activity, last 7 days</h3></div>
            <div class="chart-box"><canvas id="activityChart"></canvas></div>
        </div>

        <div class="card-box">
            <div class="card-head"><h3>New customers, last 6 months</h3></div>
            <div class="chart-box"><canvas id="monthChart"></canvas></div>
        </div>
    </div>

    <div class="grid-3">
        <div class="card-box">
            <div class="card-head"><h3>Products by status</h3></div>
            <div class="chart-box"><canvas id="productStatusChart"></canvas></div>
        </div>

        <div class="card-box">
            <div class="card-head"><h3>Customers by status</h3></div>
            <div class="chart-box"><canvas id="statusChart"></canvas></div>
        </div>

        <div class="card-box">
            <div class="card-head"><h3>Admin users by type</h3></div>
            <div class="chart-box"><canvas id="adminChart"></canvas></div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card-box">
            <div class="card-head">
                <h3>Latest products</h3>
                <a href="{{ url('/admin/products/products-list') }}">View all</a>
            </div>
            <div class="table-responsive">
                <table class="mini-table">
                    <thead><tr><th>Model</th><th>Selling price</th><th>Actual price</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($latestProducts as $product)
                            <tr>
                                <td>{{ $product->product_model }}</td>
                                <td>{{ number_format($product->product_price, 2) }}</td>
                                <td>{{ number_format($product->product_actual_price, 2) }}</td>
                                <td><span class="pill {{ $product->status }}">{{ ucfirst($product->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty">No products yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-box">
            <div class="card-head">
                <h3>Latest customers</h3>
                <a href="{{ url('/admin/customers/customers-list') }}">View all</a>
            </div>
            <div class="table-responsive">
                <table class="mini-table">
                    <thead><tr><th>Name</th><th>Email</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($latestCustomers as $customer)
                            <tr>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->email }}</td>
                                <td><span class="pill {{ $customer->status }}">{{ ucfirst($customer->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty">No customers yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card-box">
        <div class="card-head">
            <h3>Recent activity</h3>
            <a href="{{ url('/admin/activity-logs') }}">View all</a>
        </div>
        @if($recentActivity->isEmpty())
            <p class="empty">No activity yet.</p>
        @else
            <ul class="feed">
                @foreach($recentActivity as $log)
                    <li>
                        <span class="dot {{ $log->action }}"></span>
                        <div>
                            <p class="feed-text"><strong>{{ $log->user_name ?? 'System' }}</strong>: {{ $log->description }}</p>
                            <p class="feed-time">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('activityChart'), {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Actions',
            data: @json($chartValues),
            backgroundColor: '#6c63ff',
            borderRadius: 8,
            maxBarThickness: 36
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
    }
});

new Chart(document.getElementById('monthChart'), {
    type: 'line',
    data: {
        labels: @json($monthLabels),
        datasets: [{
            label: 'New customers',
            data: @json($monthValues),
            borderColor: '#1a9d5c',
            backgroundColor: 'rgba(26,157,92,.12)',
            fill: true,
            tension: .35,
            pointRadius: 4
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
    }
});

function donut(id, labels, data, colors) {
    new Chart(document.getElementById(id), {
        type: 'doughnut',
        data: { labels: labels, datasets: [{ data: data, backgroundColor: colors, borderWidth: 0 }] },
        options: { maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom' } } }
    });
}

donut('productStatusChart', ['Active', 'Deactive'],
      [{{ $stats['products_active'] }}, {{ $stats['products_inactive'] }}], ['#1a9d5c', '#e5484d']);

donut('statusChart', ['Active', 'Deactive'],
      [{{ $stats['active'] }}, {{ $stats['inactive'] }}], ['#1a9d5c', '#e5484d']);

donut('adminChart', ['Super Admin', 'Common Admin'],
      [{{ $stats['super_admins'] }}, {{ $stats['common_admins'] }}], ['#6c63ff', '#b79cff']);
</script>
@endpush