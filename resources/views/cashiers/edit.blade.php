@extends('layouts.app')

@section('content')
<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Edit Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('cashiers.index') }}">Sales</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">

        {{-- Success Notification Alerts --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Show Any Validation Errors Globally --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('cashiers.update', $order->id) }}" method="POST" id="cashierForm">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- LEFT SIDE : ORDER PRODUCTS -->
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-shopping-cart"></i>
                                EDIT ORDER PRODUCTS
                            </h3>
                            <button type="button" class="btn btn-success btn-sm ms-auto" id="addProduct">
                                <i class="bi bi-plus-square"></i> Add New
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0" id="productTable">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="30%">Item</th>
                                            <th width="10%">Stock</th>
                                            <th width="15%">Qty</th>
                                            <th width="15%">Price</th>
                                            <th width="15%">Dis (%)</th>
                                            <th width="15%">Total</th>
                                            <th width="5%">
                                                <button type="button" class="btn btn-outline-success btn-sm" id="addProductTop">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody id="productBody">
                                        {{-- 1. Check if there are back-end validation old values to rebuild --}}
                                        @if(old('products'))
                                            @foreach(old('products') as $index => $oldItem)
                                                <tr class="product-row">
                                                    <td class="row-number">{{ $loop->iteration }}</td>
                                                    <td>
                                                        <select class="form-control form-select product-select" name="products[{{ $index }}][product_id]">
                                                            <option value="">Select Product ...</option>
                                                            @foreach($products ?? [] as $product)
                                                                <option value="{{ $product->id }}"
                                                                    data-price="{{ $product->price }}"
                                                                    data-quantity="{{ $product->quantity }}"
                                                                    {{ $oldItem['product_id'] == $product->id ? 'selected' : '' }}>
                                                                    {{ $product->item }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $selectedProduct = collect($products)->firstWhere('id', $oldItem['product_id']);
                                                            $currentStock = $selectedProduct ? $selectedProduct->quantity : 0;
                                                        @endphp
                                                        <span class="badge bg-success quantity-label">{{ $currentStock }}</span>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control quantity" name="products[{{ $index }}][quantity]" value="{{ $oldItem['quantity'] ?? 1 }}" min="1">
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control price" name="products[{{ $index }}][unit_price]" value="{{ $oldItem['unit_price'] ?? 0 }}" step="0.01">
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control discount" name="products[{{ $index }}][discount]" value="{{ $oldItem['discount'] ?? 0 }}" min="0">
                                                    </td>
                                                    <td>
                                                        <input type="number" readonly class="form-control amount" name="products[{{ $index }}][amount]" value="{{ $oldItem['amount'] ?? 0 }}">
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-outline-danger btn-sm remove-product">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        {{-- 2. If no old validation exists, populate from existing database relationship records --}}
                                        @else
                                            @foreach($order->orderDetails ?? [] as $index => $detail)
                                                <tr class="product-row">
                                                    <td class="row-number">{{ $loop->iteration }}</td>
                                                    <td>
                                                        <select class="form-control form-select product-select" name="products[{{ $index }}][product_id]">
                                                            <option value="">Select Product ...</option>
                                                            @foreach($products ?? [] as $product)
                                                                <option value="{{ $product->id }}"
                                                                    data-price="{{ $product->price }}"
                                                                    data-quantity="{{ $product->quantity }}"
                                                                    {{ $detail->product_id == $product->id ? 'selected' : '' }}>
                                                                    {{ $product->item }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        {{-- Display stock layout including the item quantity already checked out inside this order --}}
                                                        @php
                                                            $matchingProduct = collect($products)->firstWhere('id', $detail->product_id);
                                                            $availableStock = $matchingProduct ? $matchingProduct->quantity : 0;
                                                        @endphp
                                                        <span class="badge bg-success quantity-label">{{ $availableStock }}</span>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control quantity" name="products[{{ $index }}][quantity]" value="{{ $detail->quantity }}" min="1">
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control price" name="products[{{ $index }}][unit_price]" value="{{ $detail->unit_price }}" step="0.01">
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control discount" name="products[{{ $index }}][discount]" value="{{ $detail->discount }}" min="0">
                                                    </td>
                                                    <td>
                                                        <input type="number" readonly class="form-control amount" name="products[{{ $index }}][amount]" value="{{ $detail->amount }}">
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-outline-danger btn-sm remove-product">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT SIDE PAYMENT AREA -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title">TOTAL <span id="grandTotal" class="badge bg-info">0.00</span></h3>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" class="form-control" name="fullname" value="{{ old('fullname', $order->customer_name) }}" placeholder="Enter Name ...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Customer Address</label>
                                <textarea class="form-control" rows="2" name="address" placeholder="Enter Address ... ">{{ old('address', $order->customer_address) }}</textarea>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Payment Method</label>
                                <div class="mt-2">
                                    @php
                                        $currentMethod = old('paid_method', $order->payment->pay_method ?? 'Cash');
                                    @endphp
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="paid_method" id="cash" value="Cash" {{ $currentMethod == 'Cash' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="cash">💵 Cash</label>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="radio" name="paid_method" id="bank" value="Bank Transfer" {{ $currentMethod == 'Bank Transfer' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="bank">🏦 Bank Transfer</label>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="radio" name="paid_method" id="credit" value="Credit Card" {{ $currentMethod == 'Credit Card' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="credit">💳 Credit Card</label>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label class="form-label">Order Total</label>
                                <input type="text" class="form-control fw-bold bg-light" id="orderTotal" readonly value="{{ old('order_total', number_format($order->total_amount, 2)) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Paid Amount</label>
                                <input type="number" class="form-control" id="paidAmount" name="paid_amount" step="0.01" value="{{ old('paid_amount', $order->payment->paid_amount ?? 0) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Returning Change</label>
                                <input type="text" class="form-control bg-light" id="changeAmount" name="balance" readonly value="{{ number_format(($order->payment->balance ?? 0), 2) }}">
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Update Order</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<script>
    // Initialize the row tracking counter accurately based on existing records rendered by Blade
    let productIndex = document.querySelectorAll('.product-row').length;

    document.addEventListener('DOMContentLoaded', function () {
        if (productIndex === 0) {
            addProductRow();
        } else {
            // Trigger arithmetic loop calculation mapping over initialized records
            calculateTotal();
        }
    });

    function addProductRow() {
        let html = `
        <tr class="product-row">
            <td class="row-number">${productIndex + 1}</td>
            <td>
                <select class="form-control form-select product-select" name="products[${productIndex}][product_id]">
                    <option value="">Select Product ...</option>
                    @foreach($products ?? [] as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-quantity="{{ $product->quantity }}">
                        {{ $product->item }}
                    </option>
                    @endforeach
                </select>
            </td>
            <td><span class="badge bg-success quantity-label">0</span></td>
            <td><input type="number" class="form-control quantity" name="products[${productIndex}][quantity]" value="1" min="1"></td>
            <td><input type="number" class="form-control price" name="products[${productIndex}][unit_price]" value="0" step="0.01"></td>
            <td><input type="number" class="form-control discount" name="products[${productIndex}][discount]" value="0" min="0"></td>
            <td><input type="number" readonly class="form-control amount" name="products[${productIndex}][amount]" value="0"></td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm remove-product"><i class="bi bi-trash"></i></button>
            </td>
        </tr>`;

        document.getElementById('productBody').insertAdjacentHTML('beforeend', html);
        productIndex++;
        updateNumber();
    }

    document.getElementById('addProduct').addEventListener('click', addProductRow);
    document.getElementById('addProductTop').addEventListener('click', addProductRow);

    document.getElementById('productBody').addEventListener('click', function(e) {
        let removeBtn = e.target.closest('.remove-product');
        if (removeBtn) {
            removeBtn.closest('tr').remove();
            updateNumber();
            calculateTotal();
        }
    });

    document.getElementById('productBody').addEventListener('change', function(e) {
        if (!e.target.classList.contains('product-select')) return;
        let row = e.target.closest('tr');
        let option = e.target.options[e.target.selectedIndex];

        row.querySelector('.price').value = option.dataset.price || 0;
        row.querySelector('.quantity-label').innerHTML = option.dataset.quantity || 0;
        calculateRow(row);
    });

    document.getElementById('productBody').addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity') || e.target.classList.contains('price') || e.target.classList.contains('discount')) {
            calculateRow(e.target.closest('tr'));
        }
    });

    function updateNumber() {
        document.querySelectorAll('.row-number').forEach((el, index) => {
            el.innerHTML = index + 1;
        });
    }

    function calculateRow(row) {
        let qty = parseFloat(row.querySelector('.quantity').value) || 0;
        let price = parseFloat(row.querySelector('.price').value) || 0;
        let discount = parseFloat(row.querySelector('.discount').value) || 0;
        let select = row.querySelector('.product-select');
        let quantity = 0;

        if (select.selectedIndex > 0) {
            quantity = parseFloat(select.options[select.selectedIndex].dataset.quantity) || 0;
        }

        if (qty > quantity) {
            alert("Only " + quantity + " item(s) available.");
            qty = quantity;
            row.querySelector('.quantity').value = quantity;
        }

        let subtotal = qty * price;
        let amount = subtotal - (subtotal * discount / 100);
        row.querySelector('.amount').value = amount.toFixed(2);

        calculateTotal();
    }

    function calculateChange() {
        let total = parseFloat(document.getElementById('grandTotal').innerHTML) || 0;
        let paid = parseFloat(document.getElementById('paidAmount').value) || 0;
        let change = paid - total;

        document.getElementById('orderTotal').value = total.toFixed(2);
        document.getElementById('changeAmount').value = change.toFixed(2);
    }

    document.getElementById('paidAmount').addEventListener('input', calculateChange);

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.amount').forEach(function(input) {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById('grandTotal').innerHTML = total.toFixed(2);
        document.getElementById('orderTotal').value = total.toFixed(2);
        calculateChange();
    }
</script>
@endsection
