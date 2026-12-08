@extends('layouts.admin')

@section('title', 'Payment Details')
@section('page-heading', 'Payment Details')

@section('content')
    @php
        $order = $payment->order;
        $customer = $order?->customer;
        $statusStyle = match ($payment->status) {
            'completed' => 'bg-emerald-400/10 text-emerald-300 ring-emerald-400/20',
            'failed', 'refunded' => 'bg-rose-400/10 text-rose-300 ring-rose-400/20',
            default => 'bg-amber-400/10 text-amber-300 ring-amber-400/20',
        };
    @endphp

    <div class="mx-auto max-w-5xl space-y-5">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <p class="gold text-[10px] font-bold uppercase tracking-[0.2em]">Transactions</p>
                <h1 class="mt-1 text-2xl font-extrabold">{{ $payment->payment_number }}</h1>
                <p class="muted mt-1 text-xs">Review the payment and its linked order.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.payments.index') }}"
                   class="surface inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold transition hover:border-[var(--gold)]">
                    <i class="fas fa-arrow-left"></i>
                    Payments
                </a>
                @can('payments.edit')
                    <a href="{{ route('admin.payments.edit', $payment) }}" class="admin-add-btn inline-flex items-center gap-2 text-xs">
                        <i class="fas fa-pen"></i>
                        Edit Payment
                    </a>
                @endcan
            </div>
        </div>

        <section class="relative overflow-hidden rounded-2xl border border-emerald-500/25 bg-gradient-to-br from-[#151d19] via-[#101613] to-[#080b09] p-5 text-white shadow-[0_18px_36px_rgba(0,0,0,.35)] sm:p-7">
            <span class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-emerald-400/10 blur-2xl"></span>
            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-medium text-emerald-300">Payment Amount</p>
                    <p class="mt-2 text-3xl font-extrabold">Rs. {{ number_format((float) $payment->amount, 2) }}</p>
                    <p class="mt-2 text-xs text-slate-400">
                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                        @if($payment->paid_at)
                            <span class="mx-1">·</span>{{ $payment->paid_at->format('d M Y, h:i A') }}
                        @endif
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold ring-1 ring-inset {{ $statusStyle }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    {{ ucfirst($payment->status) }}
                </span>
            </div>
        </section>

        <section class="surface overflow-hidden">
            <div class="border-b border-[var(--border)] px-5 py-4">
                <h2 class="text-sm font-bold">Transaction Information</h2>
                <p class="muted mt-1 text-xs">Payment identifiers and processing details.</p>
            </div>

            <dl class="grid gap-px bg-[var(--border)] sm:grid-cols-2 lg:grid-cols-3">
                <div class="bg-[var(--surface)] p-4">
                    <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Payment ID</dt>
                    <dd class="mt-1 text-sm font-bold">{{ $payment->id }}</dd>
                </div>
                <div class="bg-[var(--surface)] p-4">
                    <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Payment Number</dt>
                    <dd class="mt-1 text-sm font-bold">{{ $payment->payment_number }}</dd>
                </div>
                <div class="bg-[var(--surface)] p-4">
                    <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Transaction Reference</dt>
                    <dd class="mt-1 break-all text-sm font-bold">{{ $payment->transaction_id ?: '—' }}</dd>
                </div>
                <div class="bg-[var(--surface)] p-4">
                    <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Created</dt>
                    <dd class="mt-1 text-sm font-bold">{{ $payment->created_at?->format('d M Y, h:i A') ?? '—' }}</dd>
                </div>
                <div class="bg-[var(--surface)] p-4">
                    <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Payment Method</dt>
                    <dd class="mt-1 text-sm font-bold">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</dd>
                </div>
                <div class="bg-[var(--surface)] p-4">
                    <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Status</dt>
                    <dd class="mt-1 text-sm font-bold">{{ ucfirst($payment->status) }}</dd>
                </div>
            </dl>
        </section>

        <section class="surface overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-[var(--border)] px-5 py-4">
                <div>
                    <h2 class="text-sm font-bold">Linked Order</h2>
                    <p class="muted mt-1 text-xs">Order and customer details for this transaction.</p>
                </div>
                @if($order && \Illuminate\Support\Facades\Route::has('admin.orders.show') && auth()->user()->can('orders.show'))
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-bold text-emerald-400 hover:text-emerald-300">
                        View Order <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                @endif
            </div>

            @if($order)
                <dl class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Order Number</dt>
                        <dd class="mt-1 text-sm font-bold">{{ $order->order_number }}</dd>
                    </div>
                    <div>
                        <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Order Status</dt>
                        <dd class="mt-1 text-sm font-bold">{{ ucfirst($order->status) }}</dd>
                    </div>
                    <div>
                        <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Order Total</dt>
                        <dd class="mt-1 text-sm font-bold">Rs. {{ number_format((float) $order->total, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Customer</dt>
                        <dd class="mt-1 text-sm font-bold">{{ $customer?->name ?? 'Guest customer' }}</dd>
                    </div>
                    <div>
                        <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Phone</dt>
                        <dd class="mt-1 text-sm font-bold">{{ $customer?->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="muted text-[10px] font-semibold uppercase tracking-wide">Email</dt>
                        <dd class="mt-1 break-all text-sm font-bold">{{ $customer?->email ?: '—' }}</dd>
                    </div>
                </dl>
            @else
                <p class="muted p-5 text-sm">No order is linked to this payment.</p>
            @endif
        </section>
    </div>
@endsection
