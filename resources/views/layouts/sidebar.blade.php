<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    <div class="sidebar-brand">
        <a href="{{ route('home') }}" class="brand-link">

            <img
                src="{{ asset('assets/img/AdminLTELogo.png') }}"
                alt="AdminLTE Logo"
                class="brand-image opacity-75 shadow" />

            <span class="brand-text fw-light">
                POS
            </span>

        </a>
    </div>


    <div class="sidebar-wrapper">

        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                data-accordion="false">


                {{-- Users --}}
                <li class="nav-item
                    {{ request()->routeIs('users.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link
                       {{ request()->routeIs('users.*') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-people"></i>

                        <p>
                            Users
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>


                    <ul class="nav nav-treeview ps-3">


                        <li class="nav-item">

                            <a href="{{ route('users.create') }}"
                                class="nav-link
                               {{ request()->routeIs('users.create') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-pencil"></i>

                                <p>
                                    Create
                                </p>

                            </a>

                        </li>



                        <li class="nav-item">

                            <a href="{{ route('users.index') }}"
                                class="nav-link
                               {{ request()->routeIs('users.index') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-search"></i>

                                <p>
                                    Search
                                </p>

                            </a>

                        </li>


                    </ul>

                </li>




                {{-- Products --}}
                <li class="nav-item
                    {{ request()->routeIs('products.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link
                       {{ request()->routeIs('products.*') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-box-seam"></i>

                        <p>
                            Products
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview ps-3">

                        <li class="nav-item">

                            <a href="{{ route('products.create') }}"
                                class="nav-link
                               {{ request()->routeIs('products.create') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-pencil"></i>

                                <p>
                                    Create
                                </p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('products.index') }}"
                                class="nav-link
                               {{ request()->routeIs('products.index') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-search"></i>

                                <p>
                                    Search
                                </p>

                            </a>

                        </li>

                    </ul>

                </li>

                {{-- Cashiers --}}
                <li class="nav-item
                    {{ request()->routeIs('cashiers.*') ? 'menu-open' : '' }}">

                    <a href="#"
                        class="nav-link
                       {{ request()->routeIs('cashiers.*') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-credit-card"></i>

                        <p>
                            Cashiers
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview ps-3">

                        <li class="nav-item">

                            <a href="{{ route('cashiers.scanCreate') }}"
                                class="nav-link
                               {{ request()->routeIs('cashiers.scanCreate') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-pencil"></i>

                                <p>
                                    Create <small> - Scan</small>
                                </p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('cashiers.create') }}"
                                class="nav-link
                               {{ request()->routeIs('cashiers.create') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-pencil"></i>

                                <p>
                                    Create <small> - Manual</small>
                                </p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('cashiers.index') }}"
                                class="nav-link
                               {{ request()->routeIs('cashiers.index') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-search"></i>

                                <p>
                                    Search
                                </p>

                            </a>

                        </li>

                    </ul>

                </li>


            </ul>

        </nav>

    </div>

</aside>
