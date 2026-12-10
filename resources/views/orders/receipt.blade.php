<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $restaurantName }} - Order {{ $order->order_number }}</title>
    @if($order->status === 'pending')
        <meta http-equiv="refresh" content="15">
    @endif
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, sans-serif;
            color: #172019;
            background: #f4f5f2;
        }

        * { box-sizing: border-box; }

        body { margin: 0; padding: 20px 12px; }

        .receipt-card {
            width: min(100%, 560px);
            margin: 0 auto;
            overflow: hidden;
            border: 1px solid #e4e6df;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 16px 42px rgba(20, 32, 24, .1);
        }

        .receipt-header {
            padding: 18px 18px 16px;
            text-align: center;
            color: #fff;
            background: linear-gradient(135deg, #14221a, #263d2d);
        }

        .receipt-logo {
            display: block;
            width: 58px;
            height: 58px;
            margin: 0 auto 8px;
            border-radius: 14px;
            object-fit: contain;
            background: #fff;
        }

        .receipt-mark {
            display: grid;
            width: 46px;
            height: 46px;
            margin: 0 auto 8px;
            place-items: center;
            border: 1px solid #d6ad69;
            border-radius: 11px;
            color: #efd39a;
            font-size: 21px;
            font-weight: 800;
        }

        h1 { margin: 0; font-size: 20px; }
        .receipt-header p { margin: 4px 0 0; color: #dce5dc; font-size: 11px; }

        .receipt-content { padding: 16px 18px 18px; }

        .receipt-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 999px;
            padding: 7px 11px;
            color: #087848;
            background: #e8f7ef;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .receipt-status::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .receipt-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin: 12px 0;
        }

        .receipt-detail {
            min-width: 0;
            border: 1px solid #edf0ea;
            border-radius: 9px;
            padding: 9px 10px;
        }

        .receipt-detail span {
            display: block;
            margin-bottom: 3px;
            color: #778078;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .receipt-detail strong {
            display: block;
            overflow-wrap: anywhere;
            font-size: 11px;
        }

        .items-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .items-table th {
            padding: 8px 6px;
            border-bottom: 1px solid #e7eae4;
            color: #778078;
            font-size: 10px;
            text-align: left;
            text-transform: uppercase;
        }
        .items-table td { padding: 9px 6px; border-bottom: 1px solid #edf0ea; }
        .items-table th:last-child, .items-table td:last-child { text-align: right; }
        .items-table th:nth-child(2), .items-table td:nth-child(2) { text-align: center; }

        .receipt-total {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 12px;
            border-radius: 9px;
            padding: 12px;
            color: #fff;
            background: #19271e;
            font-size: 13px;
            font-weight: 800;
        }

        .receipt-total strong { color: #efd39a; }

        .receipt-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .receipt-actions button, .receipt-actions a {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 10px;
            padding: 0 16px;
            color: #172019;
            background: #efd39a;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .receipt-actions a { border: 1px solid #e4e6df; background: #fff; }
        .receipt-note { margin: 18px 0 0; color: #778078; font-size: 11px; text-align: center; line-height: 1.6; }

        .pending-state { padding: 34px 24px; text-align: center; }
        .pending-state-mark {
            display: grid;
            width: 42px;
            height: 42px;
            margin: 0 auto;
            place-items: center;
            border-radius: 50%;
            color: #9b7339;
            background: #f8f0df;
            font-size: 16px;
            font-weight: 800;
        }
        .pending-state h2 { margin: 12px 0 7px; font-size: 18px; }
        .pending-state p { margin: 0; color: #68736a; font-size: 13px; line-height: 1.6; }

        @media (max-width: 480px) {
            body { padding: 10px 8px; }
            .receipt-header { padding: 16px 12px 14px; }
            .receipt-content { padding: 14px 12px 16px; }
            .receipt-details { gap: 6px; }
            .receipt-detail { padding: 8px; }
            h1 { font-size: 18px; }
        }

        @media print {
            @page { margin: 12mm; }
            :root { background: #fff; }
            body { padding: 0; }
            .receipt-card { width: 100%; border: 0; border-radius: 0; box-shadow: none; }
            .receipt-actions, .receipt-note { display: none !important; }
            .receipt-header, .receipt-total {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <main class="receipt-card">
        <header class="receipt-header">
            @if($restaurantLogo)
                <img class="receipt-logo" src="{{ asset('storage/' . $restaurantLogo) }}" alt="{{ $restaurantName }} logo">
            @else
                <div class="receipt-mark" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($restaurantName, 0, 1)) }}</div>
            @endif
            <h1>{{ $restaurantName }}</h1>
            <p>Order confirmation receipt</p>
        </header>

        @if($order->status === 'confirmed')
            <section class="receipt-content">
                <span class="receipt-status">Confirmed</span>

                <div class="receipt-details">
                    <div class="receipt-detail">
                        <span>Order ID</span>
                        <strong>{{ $order->order_number }}</strong>
                    </div>
                    <div class="receipt-detail">
                        <span>Order date &amp; time</span>
                        <strong>{{ $order->created_at?->format('d M Y, h:i A') ?? '—' }}</strong>
                    </div>
                    <div class="receipt-detail">
                        <span>Customer</span>
                        <strong>{{ $order->customer?->name ?? 'Customer' }}</strong>
                    </div>
                    <div class="receipt-detail">
                        <span>Phone number</span>
                        <strong>{{ $order->customer?->phone ?? '—' }}</strong>
                    </div>
                </div>

                <table class="items-table">
                    <thead>
                        <tr><th>Food item</th><th>Qty</th><th>Amount</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items ?? [] as $item)
                            @php
                                $quantity = (int) data_get($item, 'quantity', 1);
                                $unitPrice = (float) data_get($item, 'unit_price', 0);
                                $lineTotal = (float) data_get($item, 'line_total', $unitPrice * $quantity);
                            @endphp
                            <tr>
                                <td>
                                    {{ data_get($item, 'name', 'Food item') }}
                                    @if(data_get($item, 'size'))
                                        <small style="display:block;color:#778078;margin-top:3px">{{ data_get($item, 'size') }}</small>
                                    @endif
                                </td>
                                <td>{{ $quantity }}</td>
                                <td>Rs. {{ number_format($lineTotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="receipt-total">
                    <span>Total amount</span>
                    <strong>Rs. {{ number_format((float) $order->total, 2) }}</strong>
                </div>

                <div class="receipt-actions">
                    <button type="button" onclick="window.print()">
                        Print / Save as PDF
                    </button>
                </div>
                <p class="receipt-note">To download a PDF, choose “Save as PDF” in the print destination options.</p>
            </section>
        @elseif($order->status === 'pending')
            <section class="pending-state" aria-live="polite">
                <span class="pending-state-mark" aria-hidden="true">...</span>
                <h2>Order received</h2>
                <p>Order <strong>{{ $order->order_number }}</strong> is waiting for restaurant confirmation. This page will refresh automatically.</p>
                @if(session('success'))
                    <p style="margin-top:10px">{{ session('success') }}</p>
                @endif
            </section>
        @else
            <section class="pending-state">
                <span class="pending-state-mark" aria-hidden="true">!</span>
                <h2>Order not confirmed</h2>
                <p>Order <strong>{{ $order->order_number }}</strong> is currently {{ $order->status }}. Please contact the restaurant for assistance.</p>
            </section>
        @endif
    </main>
</body>
</html>
