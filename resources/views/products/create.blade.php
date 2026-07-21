@extends('layouts.app')

@section('title', "Products | create")

@section('content')
<main class="app-main">

    <!-- Header -->
    <div class="app-content-header">
        <div class="container-fluid">

            <div class="row">

                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">
                        Create Product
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
                            Create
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
                        Product
                    </h3>


                    <div class="card-tools">

                        <button type="button"
                            class="btn btn-tool"
                            data-card-widget="collapse">

                            <i class="fas fa-minus"></i>

                        </button>


                    </div>

                </div>


                <div class="card-body">


                    <form action="{{ route('products.store') }}"
                        method="POST"
                        class="needs-validation"
                        novalidate>

                        @csrf


                        <div class="row">


                            <!-- Item -->
                            <div class="col-md-6 mb-3">

                                <label for="item"
                                    class="form-label">

                                    Item
                                    <span class="text-danger">*</span>

                                </label>


                                <input type="text"
                                    id="item"
                                    name="item"
                                    value="{{ old('item') }}"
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

                                <label for="brand"
                                    class="form-label">

                                    Brand

                                </label>


                                <input type="text"
                                    id="brand"
                                    name="brand"
                                    value="{{ old('brand') }}"
                                    class="form-control @error('brand') is-invalid @enderror">


                                @error('brand')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror

                            </div>

                            <!-- Price -->
                            <div class="col-md-4 mb-3">

                                <label for="price"
                                    class="form-label">

                                    Price
                                    <span class="text-danger">*</span>

                                </label>


                                <input type="number"
                                    step="0.01"
                                    id="price"
                                    name="price"
                                    value="{{ old('price') }}"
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

                                <label for="quantity"
                                    class="form-label">

                                    Quantity
                                    <span class="text-danger">*</span>

                                </label>


                                <input type="number"
                                    id="quantity"
                                    name="quantity"
                                    value="{{ old('quantity',0) }}"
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

                                <label for="quantity_alert"
                                    class="form-label">

                                    Quantity Alert

                                </label>


                                <input type="number"
                                    id="quantity_alert"
                                    name="quantity_alert"
                                    value="{{ old('quantity_alert',5) }}"
                                    class="form-control @error('quantity_alert') is-invalid @enderror">


                                @error('quantity_alert')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror

                            </div>


                            <!-- Description -->
                            <div class="col-md-12 mb-3">

                                <label for="description"
                                    class="form-label">

                                    Description

                                </label>


                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>


                                @error('description')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror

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

                                Save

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
