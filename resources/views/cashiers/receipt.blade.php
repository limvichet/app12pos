<style>
    .receipt {
        width: 58mm;
        margin: auto;
        padding: 2mm;
        font-family: "Courier New", monospace;
        font-size: 11px;
        color: #000;
        background: #fff;
    }

    .center {
        text-align: center;
    }

    .right {
        text-align: right;
    }

    .bold {
        font-weight: bold;
    }

    .divider {
        border-top: 1px dashed #000;
        margin: 5px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 2px 0;
        font-size: 10px;
        vertical-align: top;
    }

    th {
        border-bottom: 1px dashed #000;
    }

    .totals td {
        padding: 2px 0;
    }

    .footer {
        margin-top: 8px;
        text-align: center;
        font-size: 10px;
    }

    @media print {

        @page {
            size: 58mm auto;
            margin: 0;
        }

        body {
            margin: 0;
        }

        .receipt {
            width: 58mm;
            padding: 2mm;
        }
    }
</style>

<div class="receipt">

    {{-- Company --}}
    <div class="center">
        <div class="bold" style="font-size:16px">
            {{ config('app.name') }}
        </div>

        <div>POS System</div>

        <div>Phnom Penh, Cambodia</div>

        <div>Tel : +855 12 856 917</div>
    </div>

    <div class="divider"></div>

    {{-- Invoice Information --}}

    <table>
        <tr>
            <td>Invoice</td>
            <td class="right">
                #{{ str_pad($order->id,6,'0',STR_PAD_LEFT) }}
            </td>
        </tr>

        <tr>
            <td>Date</td>
            <td class="right">
                {{ $order->created_at->format('d/m/Y H:i') }}
            </td>
        </tr>

        <tr>
            <td>Customer</td>
            <td class="right">
                {{ $order->customer_name ?? 'Walk-in Customer' }}
            </td>
        </tr>

        <tr>
            <td>Payment</td>
            <td class="right">
                {{ $order->payment->pay_method ?? 'Cash' }}
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    {{-- Product List --}}

    <table>

        <thead>

            <tr>
                <th align="left">Item</th>
                <th align="center">Qty</th>
                <th align="right">Price</th>
                <th align="right">Total</th>
            </tr>

        </thead>

        <tbody>

            @foreach($order->orderDetails as $item)

            <tr>

                <td>{{ $item->product->item }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->unit_price }}</td>
                <td>{{ $item->amount }}</td>

            </tr>

            <tr>

                <td></td>

                <td align="center">

                    {{ $item->qty }}

                </td>

                <td align="right">

                    {{ number_format($item->price,2) }}

                </td>

                <td align="right">

                    {{ number_format($item->qty * $item->price,2) }}

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="divider"></div>

    {{-- Totals --}}

    <table class="totals">

        <tr>

            <td>Subtotal</td>

            <td class="right">

                {{ number_format($order->subtotal,2) }}

            </td>

        </tr>

        <tr>

            <td>Discount</td>

            <td class="right">

                {{ number_format($order->discount ?? 0,2) }}

            </td>

        </tr>

        <tr>

            <td>Tax</td>

            <td class="right">

                {{ number_format($order->tax ?? 0,2) }}

            </td>

        </tr>

        <tr class="bold">

            <td>TOTAL</td>

            <td class="right">

                {{ number_format($order->total_amount,2) }}

            </td>

        </tr>

        <tr>

            <td>Paid</td>

            <td class="right">

                {{ number_format($order->payment->paid_amount ?? 0,2) }}

            </td>

        </tr>

        <tr>

            <td>Change</td>

            <td class="right">

                {{ number_format($order->payment->balance ?? 0,2) }}

            </td>

        </tr>

    </table>

    <div class="divider"></div>

    <div class="footer">

        <strong>*** THANK YOU ***</strong>

        <br>

        Please Come Again

        <br><br>

        {{ $order->created_at->format('d/m/Y H:i:s') }}

    </div>

</div>
