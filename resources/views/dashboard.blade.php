@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Admin Overview')

@section('content')

@php
    // ---- Reservation numbers: counted directly from the database (case-insensitive status) ----
    $byStatus = \App\Models\Reservation::pluck('status')
        ->map(fn ($s) => strtolower(trim((string) $s)))
        ->countBy();

    $totalReservations     = (int) $byStatus->sum();
    $pendingReservations   = (int) (($byStatus['pending'] ?? 0) + ($byStatus[''] ?? 0)); // empty status = pending
    $confirmedReservations = (int) ($byStatus['confirmed'] ?? 0);
    $completedReservations = (int) ($byStatus['completed'] ?? 0);
    $cancelledReservations = (int) (($byStatus['cancelled'] ?? 0) + ($byStatus['canceled'] ?? 0));

    // ---- Other stats (from controller) ----
    $totalCategories = $stats['categories'] ?? 0;
    $totalMenuItems  = $stats['menu_items'] ?? 0;
    $totalContacts   = $stats['contacts'] ?? 0;
    $totalCustomers  = $stats['customers'] ?? 0;
    $totalOrders     = $stats['orders'] ?? 0;
    $totalRevenue    = $stats['revenue'] ?? 0;
    $totalReviews    = $stats['reviews'] ?? 0;

    $pct = fn ($n) => $totalReservations > 0 ? ($n / $totalReservations) * 100 : 0;
    $completionRate = $totalReservations > 0 ? round(($completedReservations / $totalReservations) * 100) : 0;

    $statusRows = [
        ['Pending',   $pendingReservations,   $pct($pendingReservations),   '#f59e0b'],
        ['Confirmed', $confirmedReservations, $pct($confirmedReservations), '#0d9488'],
        ['Completed', $completedReservations, $pct($completedReservations), '#16a34a'],
        ['Cancelled', $cancelledReservations, $pct($cancelledReservations), '#ef4444'],
    ];

    // ---- Last 6 months: sales (completed orders) + order count, for the graph ----
    $months = [];
    for ($i = 5; $i >= 0; $i--) {
        $m = now()->copy()->startOfMonth()->subMonthsNoOverflow($i);
        $months[$m->format('Y-m')] = ['label' => $m->format('M Y'), 'sales' => 0.0, 'orders' => 0];
    }
    try {
        $orderRows = \App\Models\Order::where('created_at', '>=', now()->copy()->startOfMonth()->subMonthsNoOverflow(5))
            ->get(['total', 'status', 'created_at']);
    } catch (\Throwable $e) {
        $orderRows = collect();
    }
    foreach ($orderRows as $o) {
        $k = optional($o->created_at)->format('Y-m');
        if (!$k || !isset($months[$k])) continue;
        $months[$k]['orders']++;
        if (strtolower((string) $o->status) === 'completed') {
            $months[$k]['sales'] += (float) $o->total;
        }
    }
    $chartLabels = array_column($months, 'label');
    $chartSales  = array_map(fn ($m) => round($m['sales'], 2), array_values($months));
    $chartOrders = array_column($months, 'orders');

    $keys       = array_keys($months);
    $thisMonth  = $months[end($keys)]['sales'];
    $lastMonth  = $months[$keys[count($keys) - 2]]['sales'];
    $growth     = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : null;
    $sixMonthSales  = array_sum(array_column($months, 'sales'));
    $sixMonthOrders = array_sum(array_column($months, 'orders'));

    // ---- Card colors (full class names so Tailwind can detect them) ----
    $mainCards = [
        ['Total Reservations', number_format((int) $totalReservations), 'fa-calendar-check', 'from-[#2563eb] via-[#0c1d52] to-[#030614]'],
        ['Orders',             number_format((int) $totalOrders),       'fa-receipt',        'from-[#0ea5e9] via-[#0a2150] to-[#030614]'],
        ['Customers',          number_format((int) $totalCustomers),    'fa-users',          'from-[#6366f1] via-[#14184d] to-[#030614]'],
        ['Revenue (Rs.)',      number_format((float) $totalRevenue, 2), 'fa-coins',          'from-[#06b6d4] via-[#08213f] to-[#030614]'],
    ];
    $subCards = [
        ['Menu Items',       $totalMenuItems,  'fa-utensils',    'bg-sky-400/15 text-sky-300',       'border-l-sky-400'],
        ['Categories',       $totalCategories, 'fa-layer-group', 'bg-indigo-400/15 text-indigo-300', 'border-l-indigo-400'],
        ['Contact Messages', $totalContacts,   'fa-envelope',    'bg-cyan-400/15 text-cyan-300',     'border-l-cyan-400'],
        ['Reviews',          $totalReviews,    'fa-star',        'bg-blue-400/15 text-blue-300',     'border-l-blue-400'],
    ];
    $miniStats = [
        ['6 Month Sales',  'Rs. ' . number_format($sixMonthSales, 0), 'bg-amber-500/10',   ''],
        ['6 Month Orders', number_format($sixMonthOrders),            'bg-sky-500/10',     ''],
        ['vs Last Month',  $growth === null ? '—' : ($growth >= 0 ? '+' : '') . number_format($growth, 0) . '%', 'bg-emerald-500/10',
            $growth === null ? '' : ($growth >= 0 ? 'text-emerald-500' : 'text-red-500')],
    ];

    $segBtn = 'cursor-pointer rounded-lg px-3 py-1.5 text-[11px] font-bold transition data-[on=true]:bg-gradient-to-br data-[on=true]:from-amber-300 data-[on=true]:to-amber-600 data-[on=true]:text-[#172338] data-[on=true]:shadow-md data-[on=true]:shadow-amber-500/30';
    $depth3d = 'shadow-[0_20px_30px_-12px_rgba(3,10,40,.85),inset_0_1px_0_rgba(255,255,255,.22),inset_0_-6px_10px_rgba(0,0,0,.45)] [transform:perspective(900px)_translateZ(0)] hover:[transform:perspective(900px)_rotateX(5deg)_rotateY(-5deg)_translateY(-6px)]';
    $card   = 'surface min-w-0 rounded-2xl p-4 shadow-sm';
@endphp

<div class="min-w-0 max-w-full space-y-5">

    {{-- WELCOME BANNER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#13224f] via-[#0a1230] to-[#030614] p-5 text-white shadow-[0_20px_35px_-12px_rgba(3,10,40,.8),inset_0_1px_0_rgba(255,255,255,.15)] sm:p-6">
        <span class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-blue-500/25 blur-2xl"></span>
        <span class="pointer-events-none absolute -bottom-14 left-1/3 h-36 w-36 rounded-full bg-cyan-400/10 blur-2xl"></span>

        <div class="relative flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300">Dashboard</p>
                <h1 class="mt-1 text-xl font-extrabold sm:text-2xl">Welcome to Royal Restaurant</h1>
                <p class="mt-1 text-xs text-white/70">Manage your restaurant, reservations and menu from one place.</p>
            </div>

            <a href="{{ route('admin.reports.index') }}"
               class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-gradient-to-br from-amber-300 to-amber-600 px-4 py-2.5 text-xs font-bold text-[#172338] shadow-lg shadow-amber-500/30 transition hover:-translate-y-0.5 sm:self-auto">
                <i class="fas fa-chart-line"></i> Full Reports
            </a>
        </div>
    </div>

    {{-- MAIN STAT CARDS (black-blue 3D) --}}
    <div class="grid grid-cols-2 gap-2.5 sm:gap-3 xl:grid-cols-4">
        @foreach($mainCards as [$label, $value, $icon, $gradient])
            <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br {{ $gradient }} p-3.5 text-white transition duration-300 {{ $depth3d }} sm:p-4">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1/2 rounded-t-2xl bg-gradient-to-b from-white/15 to-transparent"></span>
                <span class="pointer-events-none absolute -bottom-8 -right-6 h-24 w-24 rounded-full bg-blue-400/10 blur-sm"></span>

                <div class="relative flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[11px] font-medium text-blue-100/70 sm:text-xs">{{ $label }}</p>
                        <h3 class="mt-2 truncate text-lg font-extrabold sm:text-xl">{{ $value }}</h3>
                    </div>

                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-white/30 to-white/5 text-sm shadow-[0_6px_10px_rgba(0,0,0,.45),inset_0_1px_0_rgba(255,255,255,.4)] ring-1 ring-inset ring-white/20">
                        <i class="fas {{ $icon }}"></i>
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- SUB STAT CARDS (black-blue 3D) --}}
    <div class="grid grid-cols-2 gap-2.5 sm:gap-3 xl:grid-cols-4">
        @foreach($subCards as [$label, $value, $icon, $chip, $accent])
            <div class="relative min-w-0 overflow-hidden rounded-2xl border border-white/10 border-l-4 {{ $accent }} bg-gradient-to-br from-[#122354] to-[#060b1c] p-3.5 text-white transition duration-300 {{ $depth3d }} sm:p-4">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1/2 bg-gradient-to-b from-white/10 to-transparent"></span>

                <div class="relative flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-[11px] text-slate-400 sm:text-xs">{{ $label }}</p>
                        <h3 class="mt-2 text-lg font-extrabold">{{ number_format((int) $value) }}</h3>
                    </div>

                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-sm shadow-[0_6px_10px_rgba(0,0,0,.4),inset_0_1px_0_rgba(255,255,255,.2)] {{ $chip }}">
                        <i class="fas {{ $icon }}"></i>
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- GRAPHS --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <section class="{{ $card }} lg:col-span-2">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-extrabold">Sales Overview</h2>
                    <p class="muted mt-1 text-[11px]">Last 6 months</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <div id="metricSeg" class="inline-flex gap-0.5 rounded-xl bg-amber-500/10 p-1">
                        <button type="button" data-metric="sales" data-on="true" class="{{ $segBtn }}">Sales</button>
                        <button type="button" data-metric="orders" data-on="false" class="{{ $segBtn }}">Orders</button>
                    </div>
                    <div id="typeSeg" class="inline-flex gap-0.5 rounded-xl bg-amber-500/10 p-1">
                        <button type="button" data-type="line" data-on="true" class="{{ $segBtn }}"><i class="fas fa-chart-area"></i></button>
                        <button type="button" data-type="bar" data-on="false" class="{{ $segBtn }}"><i class="fas fa-chart-bar"></i></button>
                    </div>
                </div>
            </div>

            <div class="mb-4 grid grid-cols-3 gap-1.5 sm:gap-2">
                @foreach($miniStats as [$mLabel, $mValue, $mBg, $mText])
                    <div class="min-w-0 rounded-xl p-2 sm:px-3 sm:py-2.5 {{ $mBg }}">
                        <p class="muted text-[9px] sm:text-[10px]">{{ $mLabel }}</p>
                        <strong class="mt-0.5 block break-words text-[11px] sm:text-[13px] {{ $mText }}">{{ $mValue }}</strong>
                    </div>
                @endforeach
            </div>

            <div class="relative h-[230px] w-full overflow-hidden sm:h-[280px]">
                <canvas id="salesChart" class="!max-w-full"></canvas>
            </div>
        </section>

        {{-- RESERVATION STATUS --}}
        <section class="{{ $card }}">
            <div class="mb-4">
                <h2 class="text-sm font-extrabold">Reservation Status</h2>
                <p class="muted mt-1 text-[11px]">Share of all reservations</p>
            </div>

            <div class="relative mx-auto h-[190px] w-full max-w-[240px] sm:h-[210px]">
                <canvas id="reservationChart" class="!max-w-full"></canvas>
            </div>

            <div class="mt-4 space-y-2 text-xs">
                @foreach($statusRows as [$l, $v, $p, $c])
                    <div class="flex items-center justify-between rounded-lg px-2.5 py-1.5 hover:bg-amber-500/5">
                        <span class="flex items-center gap-2"><i class="inline-block h-2.5 w-2.5 rounded-full" style="background:{{ $c }}"></i>{{ $l }}</span>
                        <strong>{{ number_format($v) }}</strong>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- RESERVATION OVERVIEW + COMPLETION --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <section class="{{ $card }} lg:col-span-2">
            <div class="mb-4">
                <h2 class="text-sm font-extrabold">Reservation Overview</h2>
                <p class="muted mt-1 text-[11px]">Current reservation statistics</p>
            </div>

            <div class="space-y-4">
                @foreach($statusRows as [$l, $v, $p, $c])
                    <div>
                        <div class="mb-1.5 flex justify-between text-xs">
                            <span class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full" style="background:{{ $c }}"></span>{{ $l }}
                            </span>
                            <strong>{{ $v }} <span class="muted font-medium">({{ round($p) }}%)</span></strong>
                        </div>
                        <div class="h-2.5 overflow-hidden rounded-full bg-gray-200/70 dark:bg-gray-700">
                            <div class="h-full rounded-full transition-all duration-700" style="width:{{ $p }}%;background:{{ $c }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="{{ $card }}">
            <h2 class="text-sm font-extrabold">Completion Rate</h2>
            <p class="muted mt-1 text-[11px]">Completed reservations</p>

            <div class="flex items-center justify-center py-5">
                <div class="flex h-28 w-28 items-center justify-center rounded-full bg-amber-500/20"
                     style="background-image:conic-gradient(#f59e0b {{ $completionRate }}%, transparent 0);">
                    <div class="flex h-[88px] w-[88px] items-center justify-center rounded-full bg-[var(--surface)]">
                        <span class="text-2xl font-extrabold">{{ $completionRate }}%</span>
                    </div>
                </div>
            </div>

            <p class="muted text-center text-[11px]">
                {{ $completedReservations }} of {{ $totalReservations }} reservations completed
            </p>
        </section>
    </div>

    {{-- RECENT RESERVATIONS --}}
    <section class="surface overflow-hidden rounded-2xl shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 p-4 dark:border-gray-700">
            <div>
                <h2 class="text-sm font-extrabold">Recent Reservations</h2>
                <p class="muted mt-1 text-[11px]">Latest customer bookings</p>
            </div>

            <a href="{{ route('admin.reservations.index') }}" class="gold text-xs font-bold">View All <i class="fas fa-arrow-right ml-1"></i></a>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[480px] text-left text-xs">
                <thead>
                    <tr>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Guests</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentReservations as $reservation)
                        @php
                            $status = strtolower($reservation->status ?? 'pending');
                            $statusClass = match($status) {
                                'confirmed' => 'bg-teal-500/10 text-teal-600',
                                'completed' => 'bg-green-500/10 text-green-600',
                                'cancelled', 'canceled' => 'bg-red-500/10 text-red-500',
                                default => 'bg-amber-500/10 gold',
                            };
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $reservation->name ?? $reservation->customer_name ?? 'Customer' }}</td>
                            <td class="muted px-4 py-3">
                                {{ $reservation->reservation_date ? \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') : '—' }}
                            </td>
                            <td class="muted px-4 py-3">{{ $reservation->guests ?? $reservation->number_of_guests ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold capitalize {{ $statusClass }}">{{ $status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted px-3 py-8 text-center">
                                <i class="fas fa-calendar-times mb-2 block text-2xl"></i>
                                No reservations found yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- RECENT ORDERS --}}
    <section class="surface overflow-hidden rounded-2xl shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 p-4 dark:border-gray-700">
            <div>
                <h2 class="text-sm font-extrabold">Recent Orders</h2>
                <p class="muted mt-1 text-[11px]">Latest customer orders</p>
            </div>

            <a href="{{ route('admin.orders.index') }}" class="gold text-xs font-bold">View Orders <i class="fas fa-arrow-right ml-1"></i></a>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[480px] text-left text-xs">
                <thead>
                    <tr>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $order->order_number }}</td>
                            <td class="px-4 py-3">{{ $order->customer?->name ?? 'Guest' }}</td>
                            <td class="px-4 py-3 font-semibold">Rs. {{ number_format((float) $order->total, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="gold rounded-full bg-amber-500/10 px-2.5 py-1 text-[10px] font-bold capitalize">{{ $order->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted px-3 py-8 text-center">No orders found yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- MENU ITEMS --}}
    <section class="{{ $card }}">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-extrabold">Menu Items</h2>
                <p class="muted mt-1 text-[11px]">Recently added restaurant dishes</p>
            </div>

            <a href="{{ route('admin.menu-items.index') }}" class="gold text-xs font-bold">Manage Menu <i class="fas fa-arrow-right ml-1"></i></a>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @forelse($popularMenuItems as $item)
                <div class="flex items-center gap-3 rounded-xl border border-gray-200 p-3 transition duration-200 hover:-translate-y-0.5 hover:border-amber-500/60 hover:shadow-md dark:border-gray-700">

                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="h-12 w-12 shrink-0 rounded-xl object-cover">
                    @else
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-300 to-orange-500 text-sm text-white">
                            <i class="fas fa-utensils"></i>
                        </span>
                    @endif

                    <div class="min-w-0">
                        <h4 class="truncate text-[13px] font-bold">{{ $item->name }}</h4>
                        <p class="muted mt-0.5 text-[11px]">{{ $item->category?->name ?? 'Uncategorized' }}</p>
                        <p class="gold mt-1 text-xs font-bold">Rs. {{ number_format((float) ($item->price ?? 0), 2) }}</p>
                    </div>
                </div>
            @empty
                <div class="muted col-span-full py-6 text-center text-xs">No menu items available.</div>
            @endforelse
        </div>
    </section>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    if (typeof Chart === 'undefined') return;

    const LABELS = @json($chartLabels);
    const SERIES = { sales: @json($chartSales), orders: @json($chartOrders) };
    const RES = {
        pending: {{ (int) $pendingReservations }},
        confirmed: {{ (int) $confirmedReservations }},
        completed: {{ (int) $completedReservations }},
        cancelled: {{ (int) $cancelledReservations }}
    };

    let metric = 'sales', type = 'line';
    let salesChart = null, resChart = null;

    function isDark() {
        return document.documentElement.classList.contains('dark') ||
               document.body.classList.contains('dark') ||
               document.documentElement.getAttribute('data-theme') === 'dark';
    }
    function theme() {
        return isDark()
            ? { text: '#aab4c5', grid: 'rgba(255,255,255,.07)', tipBg: '#0f1726', tipText: '#fff', ring: '#1f2a3d' }
            : { text: '#6b7280', grid: 'rgba(23,35,56,.07)',   tipBg: '#172338', tipText: '#fff', ring: '#ffffff' };
    }
    function short(v) { return v >= 1000000 ? (v/1000000).toFixed(1) + 'M' : v >= 1000 ? (v/1000).toFixed(v >= 10000 ? 0 : 1) + 'k' : v; }

    function buildSales() {
        const canvas = document.getElementById('salesChart');
        const ctx = canvas.getContext('2d');
        const t = theme();
        const isMoney = metric === 'sales';

        const grad = ctx.createLinearGradient(0, 0, 0, canvas.parentElement.clientHeight || 280);
        if (type === 'line') {
            grad.addColorStop(0, 'rgba(245,158,11,.45)');
            grad.addColorStop(1, 'rgba(245,158,11,0)');
        } else {
            grad.addColorStop(0, '#fcd34d');
            grad.addColorStop(1, '#f59e0b');
        }

        if (salesChart) salesChart.destroy();
        salesChart = new Chart(ctx, {
            type: type,
            data: {
                labels: LABELS,
                datasets: [{
                    label: isMoney ? 'Sales' : 'Orders',
                    data: SERIES[metric],
                    borderColor: '#f59e0b',
                    backgroundColor: grad,
                    borderWidth: type === 'line' ? 2.5 : 0,
                    fill: type === 'line',
                    tension: 0.4,
                    pointRadius: type === 'line' ? 3.5 : 0,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#f59e0b',
                    pointBorderColor: t.ring,
                    pointBorderWidth: 2,
                    borderRadius: 8,
                    maxBarThickness: 42
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                animation: { duration: 700, easing: 'easeOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: t.tipBg, titleColor: t.tipText, bodyColor: t.tipText,
                        padding: 10, cornerRadius: 10, displayColors: false,
                        callbacks: {
                            label: c => isMoney
                                ? 'Rs. ' + Number(c.parsed.y).toLocaleString(undefined, { maximumFractionDigits: 2 })
                                : c.parsed.y + ' orders'
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, border: { display: false },
                         ticks: { color: t.text, font: { size: 10 }, maxRotation: 0 } },
                    y: { beginAtZero: true, border: { display: false }, grid: { color: t.grid },
                         ticks: { color: t.text, font: { size: 10 }, maxTicksLimit: 5, precision: 0,
                                  callback: v => isMoney ? short(v) : v } }
                }
            }
        });
    }

    function buildReservations() {
        const t = theme();
        const total = RES.pending + RES.confirmed + RES.completed + RES.cancelled;
        const empty = total === 0;

        const centerText = {
            id: 'centerText',
            afterDraw(chart) {
                const { ctx, chartArea: a } = chart;
                const x = (a.left + a.right) / 2, y = (a.top + a.bottom) / 2;
                ctx.save();
                ctx.textAlign = 'center';
                ctx.fillStyle = isDark() ? '#fff' : '#172338';
                ctx.font = '800 24px sans-serif';
                ctx.fillText(total, x, y + 4);
                ctx.fillStyle = t.text;
                ctx.font = '600 10px sans-serif';
                ctx.fillText('BOOKINGS', x, y + 20);
                ctx.restore();
            }
        };

        if (resChart) resChart.destroy();
        resChart = new Chart(document.getElementById('reservationChart'), {
            type: 'doughnut',
            data: {
                labels: empty ? ['No reservations'] : ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
                datasets: [{
                    data: empty ? [1] : [RES.pending, RES.confirmed, RES.completed, RES.cancelled],
                    backgroundColor: empty ? ['rgba(150,150,150,.25)'] : ['#f59e0b', '#0d9488', '#16a34a', '#ef4444'],
                    borderColor: t.ring, borderWidth: 3, borderRadius: 6, hoverOffset: 6
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: !empty, backgroundColor: t.tipBg, titleColor: t.tipText, bodyColor: t.tipText,
                               padding: 10, cornerRadius: 10 }
                }
            },
            plugins: [centerText]
        });
    }

    // Toggle state lives in data-on (styled by Tailwind data-[on=true]: variants)
    function setActive(seg, attr, val) {
        seg.querySelectorAll('button').forEach(b => b.dataset.on = String(b.dataset[attr] === val));
    }

    document.getElementById('metricSeg').addEventListener('click', function (e) {
        const b = e.target.closest('button'); if (!b) return;
        metric = b.dataset.metric; setActive(this, 'metric', metric); buildSales();
    });
    document.getElementById('typeSeg').addEventListener('click', function (e) {
        const b = e.target.closest('button'); if (!b) return;
        type = b.dataset.type; setActive(this, 'type', type); buildSales();
    });

    buildSales();
    buildReservations();

    // Re-draw when the admin theme (dark/light) is toggled
    const redraw = function () { buildSales(); buildReservations(); };
    new MutationObserver(redraw).observe(document.documentElement, { attributes: true, attributeFilter: ['class', 'data-theme'] });
    new MutationObserver(redraw).observe(document.body, { attributes: true, attributeFilter: ['class'] });
})();
</script>

@endsection