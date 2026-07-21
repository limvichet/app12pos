@extends('layouts.app')

@section('title', 'Sales & Invoices')

@section('content')
<main class="app-main">

    <!-- Page Header -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Sales Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Sales</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="app-content">
        <div class="container-fluid">

            {{-- Success Notification Alerts --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Main Control Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-light">
                    <h3 class="card-title m-0">Order Records</h3>
                    {{-- Open new sales terminal point --}}
                    <a href="{{ route('cashiers.create') }}" class="btn btn-primary btn-sm ms-auto">
                        <i class="bi bi-plus-circle me-1"></i> New Sale Terminal
                    </a>
                </div>

                <!-- Search/Filters for Cashier History -->
                <form method="GET" action="{{ route('cashiers.index') }}">
                    <div class="card-body border-bottom">
                        <div class="row align-items-end">
                            <div class="col-md-3 mb-2">
                                <label class="small form-label fw-bold text-muted">Search Field</label>
                                <select class="form-select" name="filter_by">
                                    <option value="customer" @selected(request('filter_by')=='customer' )>Customer Name</option>
                                    <option value="id" @selected(request('filter_by')=='id' )>Order ID</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label class="small form-label fw-bold text-muted">Keyword</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Search orders...">
                                </div>
                            </div>

                            <div class="col-md-3 mb-2">
                                <button type="submit" class="btn btn-primary w-50-sm">
                                    <i class="bi bi-funnel"></i> Filter
                                </button>
                                <a href="{{ route('cashiers.index') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Orders History Table -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead>
                                <tr>
                                    <th width="80">Inv #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Payment Method</th>
                                    <th>Total Due</th>
                                    <th>Amount Paid</th>
                                    <th>Change Given</th>
                                    <th width="120" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders ?? [] as $order)
                                <tr>
                                    <td>
                                        <span class="fw-bold text-secondary">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $order->customer_name }}</div>
                                        <small class="text-muted"><i class="bi bi-geo-alt small"></i> {{ Str::limit($order->customer_address, 30) }}</small>
                                    </td>
                                    <td>
                                        {{ $order->created_at->format('M d, Y h:i A') }}
                                    </td>
                                    <td>
                                        @php
                                        $method = $order->payment->pay_method ?? 'Cash';
                                        $badgeClass = match($method) {
                                        'Credit Card' => 'bg-info text-dark',
                                        'Bank Transfer' => 'bg-warning text-dark',
                                        default => 'bg-success'
                                        };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $method }}</span>
                                    </td>
                                    <td class="fw-bold">
                                        ${{ number_format($order->total_amount, 2) }}
                                    </td>
                                    <td class="text-success">
                                        ${{ number_format($order->payment->paid_amount ?? $order->total_amount, 2) }}
                                    </td>
                                    <td class="text-muted">
                                        ${{ number_format(($order->payment->balance ?? 0), 2) }}
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1 align-items-center">
                                            {{-- View details or print invoice receipt --}}
                                            <a href="{{ route('cashiers.edit', $order) }}" class="btn btn-outline-primary btn-sm" title="View Details">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- <a href="{{ route('cashiers.receipt', $order) }}" class="btn btn-outline-secondary btn-sm" title="Print Invoice">
                                                <i class="bi bi-printer"></i>
                                            </a> -->

                                            <!-- Trigger button -->
<a href="javascript:void(0)"
   class="btn btn-outline-secondary btn-sm"
   onclick="printReceipt('print{{ $order->id }}')">
    <i class="bi bi-printer"></i>
</a>

<div id="print{{ $order->id }}" style="display:none">
    @include('cashiers.receipt', ['order' => $order])
</div>


                                            {{-- Delete Action Anchor --}}
                                            <a href="#"
                                                class="btn btn-outline-danger btn-sm"
                                                title="Delete Order"
                                                onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this order? This will restore item stock levels.')) { document.getElementById('delete-form-{{ $order->id }}').submit(); }">
                                                <i class="bi bi-trash"></i>
                                            </a>

                                            {{-- Hidden Form Target --}}
                                            <form id="delete-form-{{ $order->id }}" action="{{ route('cashiers.destroy', $order->id) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="bi bi-receipt fs-1 d-block mb-2 text-black-50"></i>
                                        No sales transactions found today.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination Links --}}
                @if(isset($orders) && $orders->hasPages())
                <div class="card-footer bg-white">
                    {{ $orders->withQueryString()->links() }}
                </div>
                @endif

            </div>


        </div>
    </div>


</main>
@endsection

@push('scripts')

<script>
    function printReceipt(id) {

        let content = document.getElementById(id).innerHTML;

        let printWindow = window.open('', '', 'width=400,height=700');

        printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Receipt</title>

            <style>

                body{
                    margin:0;
                    padding:5px;
                    font-family:Courier New, monospace;
                }

                .receipt-container{
                    width:58mm;
                    margin:auto;
                }

                table{
                    width:100%;
                    border-collapse:collapse;
                }

                th,td{
                    font-size:11px;
                    padding:2px;
                }

                .text-center{
                    text-align:center;
                }

                .text-right{
                    text-align:right;
                }

                @media print{
                    @page{
                        size:58mm auto;
                        margin:0;
                    }

                    body{
                        margin:0;
                    }
                }

            </style>

        </head>

        <body onload="window.print();window.close();">
        <input type="button" id="printPageButton" class="printPageButton" style="display: block; width: 100%; border: none; background-color: #008B8B; color: #fff; padding: 14px 28px; font-size: 16px; cursor: pointer; text-align: center;" value="Print Receipt" onclick="window.print()">
            ${content}

        </body>

        </html>
    `);

        // printWindow.document.close();

    }
</script>

@endpush
