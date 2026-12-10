@extends('layouts.admin')

@section('title', 'Payment Details')
@section('page-heading', 'Payment Details')

@section('content')
    @php
        $order = $payment->order;
        $customer = $order?->customer;
        $status = strtolower($payment->status);
        $statusStyle = match ($status) {
            'completed', 'paid', 'success' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300',
            'failed', 'refunded', 'cancelled' => 'border-rose-400/20 bg-rose-400/10 text-rose-300',
            default => 'border-amber-400/20 bg-amber-400/10 text-amber-300',
        };
        $methodLabel = ucfirst(str_replace('_', ' ', $payment->payment_method));
        $methodIcon = match (strtolower($payment->payment_method)) {
            'card', 'credit_card', 'debit_card' => 'fa-credit-card',
            'cash' => 'fa-money-bill-wave',
            'bank_transfer', 'bank' => 'fa-building-columns',
            'mobile_wallet', 'wallet', 'jazzcash', 'easypaisa' => 'fa-mobile-screen-button',
            default => 'fa-wallet',
        };
        $orderItems = $order?->items ?? [];
        $orderSubtotal = (float) ($order?->subtotal ?? 0);
        $orderDiscount = (float) ($order?->discount ?? 0);
        $orderTax = (float) ($order?->tax ?? 0);
        $orderTotal = (float) ($order?->total ?? $payment->amount);
    @endphp

    <div class="mx-auto max-w-4xl space-y-3">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <p class="gold text-[10px] font-bold uppercase tracking-[0.2em]">Transactions</p>
                <h1 class="mt-0.5 text-xl font-extrabold">{{ $payment->payment_number }}</h1>
                <p class="muted mt-0.5 text-[11px]">Review the payment and its linked order.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.payments.index') }}"
                   class="admin-detail-action !rounded-xl !px-3.5 !py-2.5 !text-xs"
                   style="border:1px solid var(--border);">
                    <i class="fas fa-arrow-left"></i>
                    Payments
                </a>
                @can('payments.edit')
                    <a href="{{ route('admin.payments.edit', $payment) }}"
                       class="admin-detail-action !rounded-xl !px-3.5 !py-2.5 !text-xs"
                       style="color:#111c18;background:linear-gradient(135deg,#efd39a,#d6ad69 58%,#a17b41);">
                        <i class="fas fa-pen"></i>
                        Edit Payment
                    </a>
                @endcan
            </div>
        </div>

        <section class="relative overflow-hidden rounded-2xl border border-slate-800 p-5 text-white shadow-[0_12px_28px_rgba(15,23,42,.16)] sm:p-6"
                 style="background:linear-gradient(135deg,#172033 0%,#111827 58%,#0b1120 100%);">
            <div class="absolute right-0 top-0 h-28 w-28 rounded-full bg-cyan-400/[0.03] blur-2xl"></div>

            <div class="relative flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-cyan-300/10 bg-cyan-400/10 text-base text-cyan-400">
                            <i class="fas {{ $methodIcon }}"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-cyan-400">Payment Amount</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $methodLabel }} Payment</p>
                        </div>
                    </div>
                    <p class="mt-4 break-words text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Rs. {{ number_format((float) $payment->amount, 2) }}
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full border px-4 py-2 text-xs font-bold
                    {{ $status === 'completed' || $status === 'paid' || $status === 'success'
                        ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-400'
                        : ($status === 'failed' || $status === 'refunded' || $status === 'cancelled'
                            ? 'border-rose-400/20 bg-rose-400/10 text-rose-400'
                            : 'border-amber-400/20 bg-amber-400/10 text-amber-300') }}">
                    <span class="h-2 w-2 rounded-full bg-current"></span>
                    {{ ucfirst($payment->status) }}
                </span>
            </div>
        </section>

        <section class="surface overflow-hidden !rounded-2xl p-5 shadow-[0_8px_24px_rgba(15,23,42,.07)]">
            <div class="flex items-center gap-3 border-b pb-4" style="border-color:var(--border);">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-500/10 text-sm text-blue-500">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold">Transaction Information</h2>
                    <p class="muted mt-1 text-xs">Payment identifiers and processing details.</p>
                </div>
            </div>

            <dl class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-xl border p-4" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                    <dt class="muted text-[10px] font-bold uppercase tracking-[0.14em]">Payment ID</dt>
                    <dd class="mt-2 text-sm font-bold">#{{ $payment->id }}</dd>
                </div>
                <div class="rounded-xl border p-4" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                    <dt class="muted text-[10px] font-bold uppercase tracking-[0.14em]">Payment Number</dt>
                    <dd class="mt-2 break-all text-sm font-bold">{{ $payment->payment_number }}</dd>
                </div>
                <div class="rounded-xl border p-4" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                    <dt class="muted text-[10px] font-bold uppercase tracking-[0.14em]">Transaction Reference</dt>
                    <dd class="mt-2 break-all text-sm font-bold">{{ $payment->transaction_id ?: '—' }}</dd>
                </div>
                <div class="rounded-xl border p-4" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                    <dt class="muted text-[10px] font-bold uppercase tracking-[0.14em]">Created</dt>
                    <dd class="mt-2 text-sm font-bold">{{ $payment->created_at?->format('d M Y, h:i A') ?? '—' }}</dd>
                </div>
                <div class="rounded-xl border p-4" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                    <dt class="muted text-[10px] font-bold uppercase tracking-[0.14em]">Payment Method</dt>
                    <dd class="mt-2 text-sm font-bold">{{ $methodLabel }}</dd>
                </div>
                <div class="rounded-xl border p-4" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                    <dt class="muted text-[10px] font-bold uppercase tracking-[0.14em]">Status</dt>
                    <dd class="mt-2">
                        <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold {{ $statusStyle }}">
                            <span class="h-2 w-2 rounded-full bg-current"></span>
                            {{ ucfirst($payment->status) }}
                        </span>
                    </dd>
                </div>
            </dl>
        </section>

        <section class="surface overflow-hidden !rounded-2xl p-5 shadow-[0_8px_24px_rgba(15,23,42,.07)]">
            <div class="flex items-center justify-between gap-3 border-b pb-4" style="border-color:var(--border);">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-500/10 text-sm text-blue-500">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold">Linked Order</h2>
                        <p class="muted mt-1 text-xs">Order and customer details for this transaction.</p>
                    </div>
                </div>
                @if($order && \Illuminate\Support\Facades\Route::has('admin.orders.show') && auth()->user()->can('orders.show'))
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="shrink-0 rounded-lg px-2.5 py-1.5 text-[11px] font-bold text-emerald-500 transition hover:bg-emerald-500/10">
                        View Order <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                @endif
            </div>

            @if($order)
                <dl class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-lg border p-3" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                        <dt class="muted text-[10px] font-bold uppercase tracking-[0.12em]">Order Number</dt>
                        <dd class="mt-1 text-xs font-bold">{{ $order->order_number }}</dd>
                    </div>
                    <div class="rounded-lg border p-3" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                        <dt class="muted text-[10px] font-bold uppercase tracking-[0.12em]">Order Status</dt>
                        <dd class="mt-1 text-xs font-bold">{{ ucfirst($order->status) }}</dd>
                    </div>
                    <div class="rounded-lg border p-3" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                        <dt class="muted text-[10px] font-bold uppercase tracking-[0.12em]">Order Total</dt>
                        <dd class="mt-1 text-xs font-bold">Rs. {{ number_format((float) $order->total, 2) }}</dd>
                    </div>
                    <div class="rounded-lg border p-3" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                        <dt class="muted text-[10px] font-bold uppercase tracking-[0.12em]">Customer</dt>
                        <dd class="mt-1 text-xs font-bold">{{ $customer?->name ?? 'Guest customer' }}</dd>
                    </div>
                    <div class="rounded-lg border p-3" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                        <dt class="muted text-[10px] font-bold uppercase tracking-[0.12em]">Phone</dt>
                        <dd class="mt-1 text-xs font-bold">{{ $customer?->phone ?: '—' }}</dd>
                    </div>
                    <div class="rounded-lg border p-3" style="border-color:var(--border);background:color-mix(in srgb,var(--surface) 94%,transparent);">
                        <dt class="muted text-[10px] font-bold uppercase tracking-[0.12em]">Email</dt>
                        <dd class="mt-1 break-all text-xs font-bold">{{ $customer?->email ?: '—' }}</dd>
                    </div>
                </dl>
            @else
                <p class="muted p-5 text-sm">No order is linked to this payment.</p>
            @endif
        </section>

        @if($order)
            <section class="surface overflow-hidden !rounded-2xl shadow-[0_8px_24px_rgba(15,23,42,.07)]">
                <div class="flex items-center justify-between gap-3 border-b px-5 py-4" style="border-color:var(--border);">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/10 text-sm text-emerald-500">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold">Confirmation &amp; Price Slip</h2>
                            <p class="muted mt-1 text-xs">Complete order billing summary.</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-[11px] font-bold
                        {{ strtolower($order->status) === 'confirmed'
                            ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-500'
                            : 'border-amber-400/20 bg-amber-400/10 text-amber-500' }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="p-4 sm:p-5">
                    @if(count($orderItems))
                        <div class="overflow-hidden rounded-xl border" style="border-color:var(--border);">
                            <div class="grid grid-cols-[minmax(0,1fr)_55px_100px] border-b px-3 py-2.5 text-[10px] font-bold uppercase tracking-[0.12em]"
                                 style="border-color:var(--border);color:var(--muted);">
                                <span>Food Item</span>
                                <span class="text-center">Qty</span>
                                <span class="text-right">Amount</span>
                            </div>

                            @foreach($orderItems as $item)
                                @php
                                    $itemName = data_get($item, 'name', data_get($item, 'food_name', 'Food Item'));
                                    $itemQuantity = (int) data_get($item, 'quantity', 1);
                                    $itemUnitPrice = (float) data_get($item, 'unit_price', data_get($item, 'price', 0));
                                    $itemLineTotal = (float) data_get($item, 'line_total', $itemUnitPrice * $itemQuantity);
                                    $itemSize = data_get($item, 'size');
                                @endphp
                                <div class="grid grid-cols-[minmax(0,1fr)_55px_100px] items-center border-b px-3 py-3 text-xs last:border-b-0"
                                     style="border-color:var(--border);">
                                    <div class="min-w-0">
                                        <p class="truncate font-bold">{{ $itemName }}</p>
                                        @if($itemSize)
                                            <p class="muted mt-1 text-[10px]">{{ $itemSize }}</p>
                                        @endif
                                    </div>
                                    <span class="text-center font-semibold">{{ $itemQuantity }}</span>
                                    <span class="text-right font-bold">Rs. {{ number_format($itemLineTotal, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border px-4 py-5 text-center" style="border-color:var(--border);">
                            <p class="muted text-xs">No item details are available for this order.</p>
                        </div>
                    @endif

                    <div class="mt-3 grid gap-2 sm:grid-cols-3">
                        <div class="rounded-xl border px-3 py-2.5" style="border-color:var(--border);">
                            <p class="muted text-[10px] font-bold uppercase tracking-[0.12em]">Subtotal</p>
                            <p class="mt-1 text-sm font-bold">Rs. {{ number_format($orderSubtotal, 2) }}</p>
                        </div>
                        <div class="rounded-xl border px-3 py-2.5" style="border-color:var(--border);">
                            <p class="muted text-[10px] font-bold uppercase tracking-[0.12em]">Discount</p>
                            <p class="mt-1 text-sm font-bold text-rose-500">- Rs. {{ number_format($orderDiscount, 2) }}</p>
                        </div>
                        <div class="rounded-xl border px-3 py-2.5" style="border-color:var(--border);">
                            <p class="muted text-[10px] font-bold uppercase tracking-[0.12em]">Tax</p>
                            <p class="mt-1 text-sm font-bold">Rs. {{ number_format($orderTax, 2) }}</p>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3 rounded-xl px-4 py-3.5 text-white"
                         style="background:linear-gradient(135deg,#172033,#0b1120);">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Grand Total</p>
                            <p class="mt-1 text-lg font-extrabold">Rs. {{ number_format($orderTotal, 2) }}</p>
                        </div>

                        @if($order->receipt_token && \Illuminate\Support\Facades\Route::has('orders.receipt'))
                            <a href="{{ route('orders.receipt', $order->receipt_token) }}"
                               target="_blank"
                               class="inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-[11px] font-bold"
                               style="color:#111c18;background:linear-gradient(135deg,#efd39a,#d6ad69 58%,#a17b41);">
                                <i class="fas fa-print"></i>
                                Receipt
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection