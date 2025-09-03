<aside class="admin-sidebar">
    <div class="sidebar-header px-6 mb-6">
        <div class="logo-section flex items-center gap-3 px-2">
            <img src="{{ asset('assets/images/bl-moonchild-logo.png') }}" alt="Moonchild Logo" class="admin-logo w-10 h-10 rounded-full">
            <h3 class="text-white text-xl font-semibold">Admin Panel</h3>
        </div>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav-list space-y-1 px-3">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span>Orders</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.messages.index') }}" class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <i class="fas fa-envelope w-5"></i>
                    <span>Messages</span>
                </a>
            </li>

            @if(auth()->user()->role === 'admin')
            <li class="nav-item">
                <a href="{{ route('admin.staff.index') }}" class="nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span>Staff Management</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.inventory.index') }}" class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                    <i class="fas fa-warehouse w-5"></i>
                    <span>Inventory</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.sold.index') }}" class="nav-link {{ request()->routeIs('admin.sold.*') ? 'active' : '' }}">
                    <i class="fas fa-dollar-sign w-5"></i>
                    <span>Sold</span>
                </a>
            </li>

            <!-- Reports removed -->
            @endif
        </ul>
    </nav>

    <div class="sidebar-footer mt-auto px-4 pt-6 border-t border-white/20">
        <div class="admin-info flex items-center gap-3 mb-4">
            <div class="admin-avatar text-white/90 text-3xl">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="admin-details">
                <h4 class="text-white font-semibold leading-tight">{{ Auth::user()->full_name ?? 'Admin User' }}</h4>
                <p class="text-white/80 text-sm">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <div class="sidebar-actions flex items-center gap-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-3 py-2 text-sm border border-white/30 text-white rounded-md hover:bg-white/10" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                View Store
            </a>

            <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 text-sm border border-white/30 text-white rounded-md hover:bg-white/10">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>
