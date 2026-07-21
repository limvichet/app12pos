@extends('layouts.app')

@section('title', "Users | edit")

@section('content')
<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">

                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Edit User</h1>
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
                            Edit
                        </li>
                    </ol>
                </div>

            </div>
        </div>
    </div>


    <div class="app-content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">
                        Edit User
                    </h3>
                </div>


                <div class="card-body">

                    <form action="{{ route('users.update', $user->id) }}"
                        method="POST"
                        class="needs-validation"
                        novalidate>

                        @csrf
                        @method('PUT')


                        <div class="row">


                            <!-- Name -->
                            <div class="col-md-6 mb-3">

                                <label for="name" class="form-label">
                                    Name <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}"
                                    required>

                                @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>



                            <!-- Email -->
                            <div class="col-md-6 mb-3">

                                <label for="email" class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}"
                                    required>

                                @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>



                            <!-- Password -->
                            <div class="col-md-6 mb-3">

                                <label for="password" class="form-label">
                                    Password
                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Leave empty to keep current password">

                                @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>



                            <!-- Confirm Password -->
                            <div class="col-md-6 mb-3">

                                <label for="password_confirmation" class="form-label">
                                    Confirm Password
                                </label>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control">

                            </div>



                            <!-- Is Admin -->
                            <div class="col-md-6 mb-3">

                                <label for="is_admin" class="form-label">
                                    Role
                                </label>


                                <select
                                    name="is_admin"
                                    id="is_admin"
                                    class="form-select @error('is_admin') is-invalid @enderror">


                                    @foreach ($isAdmins as $value => $label)

                                    <option value="{{ $value }}"
                                        {{ old('is_admin', $user->is_admin) == $value ? 'selected' : '' }}>

                                        {{ $label }}

                                    </option>

                                    @endforeach


                                </select>


                                @error('is_admin')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror


                            </div>


                        </div>


                        <hr>


                        <div class="d-flex justify-content-end">

                            <a href="{{ route('users.index') }}"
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
