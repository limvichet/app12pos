@extends('layouts.app')

@section('title', "Products | edit")

@section('content')
<main class="app-main">

    <!-- Header -->
    <div class="app-content-header">
        <div class="container-fluid">

            <div class="row">

                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">
                        Edit Product
                    </h1>
                </div>

                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-end">

                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">
                                Home
                            </a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('products.index') }}">
                                Products
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            Edit
                        </li>

                    </ol>

                </div>

            </div>

        </div>
    </div>


    <!-- Content -->
    <div class="app-content">

        <div class="container-fluid">


            <div class="card">


                <div class="card-header">

                    <h3 class="card-title">
                        Edit Product
                    </h3>

                </div>



                <div class="card-body">


                    <form action="{{ route('products.update', $product->id) }}"
                        method="POST"
                        class="needs-validation"
                        novalidate>

                        @csrf
                        @method('PUT')


                        <div class="row">


                            <!-- Item -->
                            <div class="col-md-6 mb-3">

                                <label for="item" class="form-label">

                                    Item
                                    <span class="text-danger">*</span>

                                </label>


                                <input
                                    type="text"
                                    id="item"
                                    name="item"
                                    value="{{ old('item', $product->item) }}"
                                    class="form-control @error('item') is-invalid @enderror"
                                    required>


                                @error('item')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror


                            </div>



                            <!-- Brand -->
                            <div class="col-md-6 mb-3">


                                <label for="brand" class="form-label">

                                    Brand

                                </label>


                                <input
                                    type="text"
                                    id="brand"
                                    name="brand"
                                    value="{{ old('brand', $product->brand) }}"
                                    class="form-control @error('brand') is-invalid @enderror">


                                @error('brand')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror


                            </div>



                            <!-- Price -->
                            <div class="col-md-4 mb-3">


                                <label for="price" class="form-label">

                                    Price
                                    <span class="text-danger">*</span>

                                </label>


                                <input
                                    type="number"
                                    step="0.01"
                                    id="price"
                                    name="price"
                                    value="{{ old('price', $product->price) }}"
                                    class="form-control @error('price') is-invalid @enderror"
                                    required>


                                @error('price')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror


                            </div>



                            <!-- Quantity -->
                            <div class="col-md-4 mb-3">


                                <label for="quantity" class="form-label">

                                    Quantity
                                    <span class="text-danger">*</span>

                                </label>


                                <input
                                    type="number"
                                    id="quantity"
                                    name="quantity"
                                    value="{{ old('quantity', $product->quantity) }}"
                                    class="form-control @error('quantity') is-invalid @enderror"
                                    required>


                                @error('quantity')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror


                            </div>



                            <!-- Quantity Alert -->
                            <div class="col-md-4 mb-3">


                                <label for="quantity_alert" class="form-label">

                                    Quantity Alert

                                </label>


                                <input
                                    type="number"
                                    id="quantity_alert"
                                    name="quantity_alert"
                                    value="{{ old('quantity_alert', $product->quantity_alert) }}"
                                    class="form-control @error('quantity_alert') is-invalid @enderror">


                                @error('quantity_alert')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror


                            </div>


                            <!-- Description -->
                            <div class="col-md-12 mb-3">


                                <label for="description" class="form-label">

                                    Description

                                </label>


                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>


                                @error('description')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror


                            </div>

                            <hr class="mb-5"/>

                            <!-- Code -->
                            <div class="col-md-6 mb-3">

                                <label for="code" class="form-label">

                                    Code

                                </label>


                                <input
                                    type="text"
                                    id="code"
                                    name="code"
                                    value="{{ $product->code }}"
                                    class="form-control"
                                    disabled>


                            </div>

                            <!-- Barcode -->
                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Barcode

                                </label>


                                <div class="border rounded p-2 text-center">


                                    @if($product->barcode)

                                        <img src="{{ route('products.barcode', $product->barcode) }}"
                                            alt="{{ $product->barcode }}"
                                            style="height:48px; width:auto;">


                                        <div class="mt-2">

                                            <strong>
                                                {{ $product->barcode }}
                                            </strong>

                                        </div>


                                    @else

                                        <span class="text-muted">
                                            No Barcode
                                        </span>

                                    @endif


                                </div>


                            </div>


                        </div>



                        <hr>



                        <div class="d-flex justify-content-end">


                            <a href="{{ route('products.index') }}"
                                class="btn btn-secondary me-2">

                                Cancel

                            </a>



                            <button type="submit"
                                class="btn btn-primary">

                                <i class="fas fa-save me-1"></i>

                                Update

                            </button>


                        </div>


                    </form>


                </div>


            </div>


        </div>

    </div>


</main>
@endsection



@push('script')

<script>
    (() => {

        'use strict';

        const forms = document.querySelectorAll('.needs-validation');


        Array.from(forms).forEach(form => {

            form.addEventListener('submit', event => {


                if (!form.checkValidity()) {

                    event.preventDefault();
                    event.stopPropagation();

                }


                form.classList.add('was-validated');


            });


        });


    })();
</script>

@endpush
