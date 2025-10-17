<header class="fixed top-0 left-0 right-0 z-50 bg-white shadow-sm border-b border-gray-200 h-12 flex items-center justify-between px-3">
    <!-- Left: Sidebar Toggle + Logo -->
    <div class="flex items-center space-x-2">
        <button id="sidebar-toggle" class="text-gray-500 hover:text-gray-700 p-1 rounded">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <span class="text-xs font-semibold text-gray-800">LOGO</span>
    </div>

    <!-- Right: Profile -->
    <div class="relative">
        <button id="profile-btn" class="flex items-center space-x-1 text-xs text-gray-700 hover:text-gray-900">
            <img src="https://via.placeholder.com/24" alt="Profile" class="w-6 h-6 rounded-full" />
            <span>Profile</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <div id="profile-dropdown"
             class="profile-dropdown absolute right-0 mt-2 w-40 bg-white rounded-md shadow-md py-1 z-50 border border-gray-200 hidden">
            <a href="#" class="block px-4 py-2 text-xs text-gray-700 hover:bg-gray-100">Settings</a>
            <a href="#" id="logout-link" class="block px-4 py-2 text-xs text-gray-700 hover:bg-gray-100">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </div>

    <script>
        document.getElementById('logout-link').addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('logout-form').submit();
        });

        // Toggle dropdown (optional)
        document.getElementById('profile-btn').addEventListener('click', function () {
            const dropdown = document.getElementById('profile-dropdown');
            dropdown.classList.toggle('hidden');
        });
    </script>

</header>
