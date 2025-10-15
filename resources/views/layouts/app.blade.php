<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontSize: {xs: "0.65rem"},
                },
            },
        };
    </script>
    <style>
        body {
            font-size: 0.75rem;
        }

        .sidebar-hidden {
            transform: translateX(-100%);
        }

        .profile-dropdown {
            display: none;
        }

        .profile-dropdown.open {
            display: block;
        }
    </style>
    <style>
        .active-link {
            @apply bg-blue-100 text-blue-600 font-semibold;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 text-gray-800 antialiased">

@include('partials.header')
<div class="min-h-screen flex flex-col">
    <div class="flex pt-12 transition-all duration-300 ease-in-out">
        @include('partials.sidebar')
        <main id="main-content"
              class="flex-1 ml-52 transition-all duration-300 ease-in-out p-4 min-h-screen bg-gray-50">
            @yield('content')
        </main>
    </div>
    <footer class="bg-white border-t border-gray-200 text-xs text-gray-500 text-center py-3">
        &copy; 2025 CDSL. All rights reserved.
    </footer>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const sidebar = document.getElementById("sidebar");
    const sidebarToggle = document.getElementById("sidebar-toggle");
    const mainContent = document.getElementById("main-content");

    sidebarToggle.addEventListener("click", () => {
        sidebar.classList.toggle("sidebar-hidden");
        if (sidebar.classList.contains("sidebar-hidden")) {
            mainContent.classList.remove("ml-52");
        } else {
            mainContent.classList.add("ml-52");
        }
    });

    const profileBtn = document.getElementById("profile-btn");
    const profileDropdown = document.getElementById("profile-dropdown");
    profileBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        profileDropdown.classList.toggle("open");
    });
    document.addEventListener("click", (e) => {
        if (!profileBtn.contains(e.target)) {
            profileDropdown.classList.remove("open");
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@stack('scripts')
</body>
</html>
