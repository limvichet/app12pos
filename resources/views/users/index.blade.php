@extends('layouts.app')

@section('title', 'Users')

@section('content')
<main class="app-main">

    <!-- Page Header -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Users</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('users.index') }}">Users</a>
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

                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Search -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Search
                    </h3>
                </div>

                <form method="GET" action="{{ route('users.index') }}">
                    <div class="card-body">

                        <div class="row align-items-end">

                            <!-- Filter By -->
                            <div class="col-md-3 mb-3">

                                <select class="form-select" name="filter_by">

                                    <option value="name"
                                        @selected(request('filter_by')=='name' )>
                                        Name
                                    </option>

                                    <option value="email"
                                        @selected(request('filter_by')=='email' )>
                                        Email
                                    </option>

                                </select>
                            </div>


                            <!-- Search -->
                            <div class="col-md-6 mb-3">

                                <div class="input-group">

                                    <span class="input-group-text">
                                        <i class="bi bi-search"></i>
                                    </span>

                                    <input
                                        type="text"
                                        name="keyword"
                                        value="{{ request('keyword') }}"
                                        class="form-control"
                                        placeholder="Search ...">

                                </div>

                            </div>


                            <!-- Buttons -->
                            <div class="col-md-3 mb-3">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                    Search
                                </button>


                                <a href="{{ route('users.index') }}"
                                    class="btn btn-secondary">

                                    Reset

                                </a>

                            </div>

                        </div>

                    </div>
                </form>



                <!-- List -->


                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle m-0">

                            <thead class="border-top">

                                <tr>

                                    <th width="60">#</th>

                                    <th>Name</th>

                                    <th>Email</th>

                                    <th width="120">Role</th>

                                    <th width="180" class="text-center">
                                        Actions
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($users as $index => $user)

                                <tr>

                                    <td>
                                        {{ $users->firstItem() + $index }}
                                    </td>

                                    <td>
                                        {{ $user->name }}
                                    </td>

                                    <td>
                                        {{ $user->email }}
                                    </td>

                                    <td>

                                        @if($user->is_admin)

                                        <span class="badge text-bg-success">
                                            Administrator
                                        </span>

                                        @else

                                        <span class="badge text-bg-secondary">
                                            User
                                        </span>

                                        @endif

                                    </td>

                                    <td class="text-center">

                                        <a href="{{ route('users.edit',$user) }}"
                                            class="btn btn-outline-secondary btn-sm">

                                            <i class="bi bi-pencil"></i>

                                        </a>

                                        <form
                                            action="{{ route('users.destroy',$user) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Delete this user?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-outline-danger btn-sm">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                                @empty

                                <tr>

                                    <td colspan="5"
                                        class="text-center text-muted py-4">

                                        No users found.

                                    </td>

                                </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                @if($users->hasPages())

                <div class="card-footer">

                    {{ $users->withQueryString()->links() }}

                </div>

                @endif

            </div>
        </div>
    </div>

</main>
@endsection
