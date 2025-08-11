<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - Moonchild')</title>
    
    @yield('styles')
</head>
<body>
    @yield('content')
    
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
