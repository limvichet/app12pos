@extends('layouts.app')

@section('content')
<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Create Cashiers (Scanner Mode)</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Cashiers</a></li>
                            <li class="breadcrumb-item active">Scan & Create</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        {{-- Scan Buffer Notice Target --}}
        <div id="scannerStatus" class="alert alert-info py-2 mb-3 d-flex align-items-center justify-content-between">
            <span><i class="bi bi-qr-code-scan me-2 animate-pulse"></i> <strong>Scanner Ready:</strong> Click anywhere on the page and fire your hardware scanner.</span>
            <input type="text" id="barcodeScannerBuffer" class="form-control form-control-sm border-primary" style="width: 200px;" placeholder="Manual barcode type & Enter...">
        </div>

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

        <form action="{{ route('cashiers.store') }}" method="POST" id="cashierForm">
            @csrf

            <div class="row">
                <!-- LEFT SIDE : ORDER PRODUCTS -->
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-shopping-cart"></i> ORDER PRODUCTS
                            </h3>
                            <button type="button" class="btn btn-success btn-sm ms-auto" id="addProduct">
                                <i class="bi bi-pencil-square"></i> Add New (Manual)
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
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody id="productBody">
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
                                                        data-barcode="{{ $product->barcode ?? '' }}"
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
                                            <td><input type="number" class="form-control quantity" name="products[{{ $index }}][quantity]" value="{{ $oldItem['quantity'] ?? 1 }}" min="1"></td>
                                            <td><input type="number" class="form-control price" name="products[{{ $index }}][unit_price]" value="{{ $oldItem['unit_price'] ?? 0 }}" step="0.01"></td>
                                            <td><input type="number" class="form-control discount" name="products[{{ $index }}][discount]" value="{{ $oldItem['discount'] ?? 0 }}" min="0"></td>
                                            <td><input type="number" readonly class="form-control amount" name="products[{{ $index }}][amount]" value="{{ $oldItem['amount'] ?? 0 }}"></td>
                                            <td>
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-product"><i class="bi bi-trash"></i></button>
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
                            <h3 class="card-title">TOTAL <span id="grandTotal" class="badge bg-info">0</span></h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" class="form-control" name="fullname" value="{{ old('fullname') }}" placeholder="Enter Name ...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Customer Address</label>
                                <textarea class="form-control" rows="2" name="address" placeholder="Enter Address ... ">{{ old('address') }}</textarea>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Payment Method</label>
                                <div class="mt-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="paid_method" id="cash" value="Cash" {{ old('paid_method', 'Cash') == 'Cash' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="cash">💵 Cash</label>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="radio" name="paid_method" id="bank" value="Bank Transfer" {{ old('paid_method') == 'Bank Transfer' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="bank">🏦 Bank Transfer</label>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="radio" name="paid_method" id="credit" value="Credit Card" {{ old('paid_method') == 'Credit Card' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="credit">💳 Credit Card</label>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label class="form-label">Order Total</label>
                                <input type="text" class="form-control fw-bold bg-light" id="orderTotal" readonly value="{{ old('order_total', '0.00') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Paid Amount</label>
                                <input type="number" class="form-control" id="paidAmount" name="paid_amount" step="0.01" value="{{ old('paid_amount', 0) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Returning Change</label>
                                <input type="text" class="form-control bg-light" id="changeAmount" name="balance" readonly value="0.00">
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button class="btn btn-primary btn-lg" type="submit"><i class="fas fa-save"></i> Save Order</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<script>
    let productIndex = document.querySelectorAll('.product-row').length;

    // Track state to compute items correctly on validation reloads
    document.addEventListener('DOMContentLoaded', function () {
        if(productIndex > 0) {
            calculateTotal();
        }
        // Focus the processing input element for instant scanning readiness
        document.getElementById('barcodeScannerBuffer').focus();
    });

    function addProductRow(selectedProductId = '') {
        let html = `
    <tr class="product-row">
        <td class="row-number">${productIndex + 1}</td>
        <td>
            <select class="form-control form-select product-select" name="products[${productIndex}][product_id]">
                <option value="">Select Product ...</option>
                @foreach($products ?? [] as $product)
                <option value="{{ $product->id }}"
                        data-price="{{ $product->price }}"
                        data-quantity="{{ $product->quantity }}"
                        data-barcode="{{ $product->barcode ?? '' }}"
                        ${selectedProductId == '{{ $product->id }}' ? 'selected' : ''}>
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
        let newRow = document.getElementById('productBody').lastElementChild;

        productIndex++;
        updateNumber();

        if (selectedProductId !== '') {
            let select = newRow.querySelector('.product-select');
            let option = select.options[select.selectedIndex];
            newRow.querySelector('.price').value = option.dataset.price || 0;
            newRow.querySelector('.quantity-label').innerHTML = option.dataset.quantity || 0;
            calculateRow(newRow);
        }

        return newRow;
    }

    // ==========================================
    // BARCODE SCANNING SYSTEM ENGINE
    // ==========================================
    let barcodeBuffer = "";
    let lastKeyTime = Date.now();

    // Hook standard inputs to intercept raw scanner output
    document.addEventListener('keydown', function(e) {
        // Prevent intercepting if typing inside text fields like name or address, EXCLUDING the buffer field
        if ((e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') && e.target.id !== 'barcodeScannerBuffer') {
            return;
        }

        const currentTime = Date.now();

        // Scanners dump data at ultra-high speed (usually < 30ms between characters)
        if (currentTime - lastKeyTime > 100) {
            barcodeBuffer = ""; // Flush human typing delay
        }

        lastKeyTime = currentTime;

        if (e.key === 'Enter') {
            if (barcodeBuffer.length >= 3) {
                e.preventDefault(); // Stop form submission action
                processScannedBarcode(barcodeBuffer);
                barcodeBuffer = "";
            }
        } else if (e.key !== 'Shift') {
            barcodeBuffer += e.key;
        }
    });

    // Handle inputs typed or submitted explicitly through the visual barcode buffer UI element
    document.getElementById('barcodeScannerBuffer').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            let val = this.value.trim();
            if (val) {
                processScannedBarcode(val);
                this.value = "";
            }
        }
    });

    function processScannedBarcode(barcode) {
        // Step 1: Search if product row matching barcode already exists in document array
        let existingRows = document.querySelectorAll('.product-row');
        for (let row of existingRows) {
            let select = row.querySelector('.product-select');
            if (select.selectedIndex > 0) {
                let currentBarcode = select.options[select.selectedIndex].dataset.barcode;
                if (currentBarcode === barcode) {
                    let qtyInput = row.querySelector('.quantity');
                    qtyInput.value = parseInt(qtyInput.value) + 1;
                    calculateRow(row);
                    animateRowHighlight(row);
                    return;
                }
            }
        }

        // Step 2: If item is not tracked inside existing cart, parse DOM options to locate definition block matching barcode
        let dynamicSelect = document.createElement('select');
        dynamicSelect.innerHTML = `@foreach($products ?? [] as $product)<option value="{{ $product->id }}" data-barcode="{{ $product->barcode ?? '' }}"></option>@endforeach`;

        let foundProductId = null;
        for (let option of dynamicSelect.options) {
            if (option.dataset.barcode === barcode) {
                foundProductId = option.value;
                break;
            }
        }

        if (foundProductId) {
            let targetRow = addProductRow(foundProductId);
            animateRowHighlight(targetRow);
        } else {
            alert("Product with barcode [" + barcode + "] not found in system database registry.");
        }
    }

    function animateRowHighlight(row) {
        row.style.transition = "background-color 0.3s ease";
        row.style.backgroundColor = "#d1e7dd";
        setTimeout(() => { row.style.backgroundColor = "transparent"; }, 800);
    }

    // ==========================================
    // STANDARD UI AND ARITHMETIC HANDLERS
    // ==========================================
    document.getElementById('addProduct').addEventListener('click', () => addProductRow());
    document.getElementById('addProductTop').addEventListener('click', () => addProductRow());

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
            alert("Only " + quantity + " item(s) available in stock inventory.");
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
