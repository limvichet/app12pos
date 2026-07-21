@extends('layouts.app')

@section('title', 'Products')

@section('content')
<main class="app-main">

    <!-- Page Header -->
    <div class="app-content-header">
        <div class="container-fluid">

            <div class="row">

                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">
                        Products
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
                            Search
                        </li>
                    </ol>

                </div>

            </div>

        </div>
    </div>


    <!-- Content -->
    <div class="app-content">

        <div class="container-fluid">


            @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>

            </div>

            @endif



            <!-- Search -->
            <div class="card">


                <div class="card-header">

                    <h3 class="card-title">
                        Search
                    </h3>

                </div>


                <form method="GET"
                    action="{{ route('products.index') }}">

                    <div class="card-body">


                        <div class="row align-items-end">


                            <!-- Filter -->
                            <div class="col-md-3 mb-3">

                                <select class="form-select"
                                    name="filter_by">


                                    <option value="item"
                                        @selected(request('filter_by')=='item' )>

                                        Product Name

                                    </option>


                                    <option value="brand"
                                        @selected(request('filter_by')=='brand' )>

                                        Brand

                                    </option>


                                </select>


                            </div>



                            <!-- Keyword -->
                            <div class="col-md-6 mb-3">


                                <div class="input-group">


                                    <span class="input-group-text">

                                        <i class="bi bi-search"></i>

                                    </span>


                                    <input type="text"
                                        name="keyword"
                                        value="{{ request('keyword') }}"
                                        class="form-control"
                                        placeholder="Search ...">


                                </div>


                            </div>



                            <!-- Button -->
                            <div class="col-md-3 mb-3">


                                <button type="submit"
                                    class="btn btn-primary">

                                    <i class="fas fa-search"></i>
                                    Search

                                </button>


                                <a href="{{ route('products.index') }}"
                                    class="btn btn-secondary">

                                    Reset

                                </a>


                            </div>


                        </div>


                    </div>

                </form>



                <!-- Table -->


                <div class="card-body p-0">


                    <div class="table-responsive">


                        <table class="table table-hover align-middle m-0">


                            <thead class="border-top">

                                <tr>

                                    <th width="60">
                                        #
                                    </th>

                                    <th>
                                        Item
                                    </th>

                                    <th>
                                        Barcode
                                    </th>

                                    <th>
                                        Brand
                                    </th>

                                    <th>
                                        Price
                                    </th>

                                    <th>
                                        Quantity
                                    </th>

                                    <th>
                                        Alert Qty
                                    </th>

                                    <th width="180"
                                        class="text-center">

                                        Actions

                                    </th>

                                </tr>


                            </thead>



                            <tbody>


                                @forelse($products as $index => $product)


                                <tr>


                                    <td>

                                        {{ $products->firstItem() + $index }}

                                    </td>



                                    <td>

                                        {{ $product->item }}

                                    </td>


                                    <td>

                                        @if($product->barcode)

                                            <img src="{{ route('products.barcode', $product->barcode) }}"
                                                alt="{{ $product->barcode }}"
                                                style="height:26px; width:auto;">

                                            <br>

                                            <small>
                                                {{ $product->barcode }}
                                            </small>

                                        @else

                                            <span class="text-muted">
                                                No Barcode
                                            </span>

                                        @endif

                                    </td>




                                    <td>

                                        {{ $product->brand }}

                                    </td>



                                    <td>

                                        {{ number_format($product->price,2) }}

                                    </td>



                                    <td>


                                        @if($product->quantity <= $product->quantity_alert)

                                            <span class="badge text-bg-danger">

                                                {{ $product->quantity }}

                                            </span>

                                            @else

                                            <span class="badge text-bg-success">

                                                {{ $product->quantity }}

                                            </span>

                                            @endif


                                    </td>



                                    <td>
                                        @if($product->quantity_alert <= 100)
                                            <span class="badge text-bg-danger">Low Stock < {{ $product->quantity_alert }}</span>
                                                @else
                                                <span class="badge text-bg-success">{{ $product->quantity_alert }} </span>
                                                @endif

                                    </td>




                                    <td class="text-center">


                                        <a href="{{ route('products.edit',$product) }}"
                                            class="btn btn-outline-secondary btn-sm">


                                            <i class="bi bi-pencil"></i>


                                        </a>



                                        <form
                                            action="{{ route('products.destroy',$product) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Delete this product?')">


                                            @csrf
                                            @method('DELETE')


                                            <button type="submit"
                                                class="btn btn-outline-danger btn-sm">


                                                <i class="bi bi-trash"></i>


                                            </button>


                                        </form>


                                    </td>


                                </tr>


                                @empty


                                <tr>

                                    <td colspan="8"
                                        class="text-center text-muted py-4">

                                        No products found.

                                    </td>

                                </tr>


                                @endforelse


                            </tbody>


                        </table>


                    </div>


                </div>



                @if($products->hasPages())


                <div class="card-footer">

                    {{ $products->withQueryString()->links() }}

                </div>


                @endif



            </div>


        </div>

    </div>


</main>
@endsection
