<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - Moonchild')</title>
    
    <!-- Vite-compiled Admin CSS -->
    @vite(['resources/css/admin.css'])
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @yield('styles')
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        @include('admin.partials.sidebar')
        
        <!-- Main Content -->
        <div class="flex-1 admin-main">
            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>
    
    @yield('scripts')
    
    <script>
        // Mobile navigation toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
            const adminSidebar = document.querySelector('.admin-sidebar');
            
            if (mobileNavToggle && adminSidebar) {
                mobileNavToggle.addEventListener('click', function() {
                    adminSidebar.classList.toggle('active');
                });
            }
            
            // Close sidebar when clicking outside
            document.addEventListener('click', function(e) {
                if (adminSidebar && !adminSidebar.contains(e.target) && !mobileNavToggle.contains(e.target)) {
                    adminSidebar.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>
