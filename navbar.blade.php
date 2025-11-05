<nav class="fixed top-0 left-0 w-full bg-green-900 border-b border-green-700 px-6 py-4 z-50 flex items-center justify-between text-white">
    <div class="flex items-center gap-4">
        <a href="{{ url('projectleader.dashboard') }}" class="flex items-center gap-3 text-white font-semibold">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="w-16 h-16 rounded-full">
            <span class="text-2xl font-bold text-white-750 tracking-wide">BambooTrack</span>
        </a>
        <button class="text-white focus:outline-none" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="flex items-center gap-5">
        <button class="relative">
            <i class="fas fa-bell"></i>
            <span class="absolute -top-2 -right-2 bg-red-600 text-xs font-bold rounded-full px-1.5">3+</span>
        </button>
        <button class="relative">
            <i class="fas fa-envelope"></i>
            <span class="absolute -top-2 -right-2 bg-red-600 text-xs font-bold rounded-full px-1.5">7</span>
        </button>

        <div class="relative">
            <button id="userDropdown" data-dropdown-toggle="userMenu" class="focus:outline-none">
                <i class="fas fa-user fa-fw"></i>
            </button>
            <div id="userMenu" class="hidden absolute right-0 mt-2 bg-white divide-y divide-gray-100 rounded-lg shadow w-44 z-50">
                <ul class="py-1 text-sm text-gray-700">
                    <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Settings</a></li>
                    <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Activity Log</a></li>
                </ul>
                <div class="py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                         <button type="button"
                            onclick="document.getElementById('logoutConfirmModal').classList.remove('hidden')"
                            class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-100 hover:text-red-700 font-semibold">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Logout Confirmation Modal -->
    <div id="logoutConfirmModal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg w-full max-w-sm shadow-lg">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Confirm Logout</h2>
            <p class="text-gray-600 mb-6">Are you sure you want to log out?</p>
            <div class="flex justify-end gap-4">
                <button onclick="document.getElementById('logoutConfirmModal').classList.add('hidden')"
                    class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400">
                    Cancel
                </button>
                <form method="POST" action="{{ route('logout') }}" onsubmit="showLogoutLoader()">
                    @csrf
                    <button type="submit"
                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Logout Loader -->
    <div id="logout-loader" class="hidden fixed inset-0 bg-black bg-opacity-70 flex flex-col items-center justify-center z-50">
        <img src="{{ asset('assets/img/bambutrack-logo.png') }}" 
            alt="Loading Logo" 
            class="w-28 h-28 rounded-full animate-spin-slow object-cover">
        <p class="text-white mt-4 text-lg font-medium">Logging out...</p>
    </div>

    <style>
    @keyframes spin-slow {
    to {
        transform: rotate(360deg);
    }
    }
    .animate-spin-slow {
    animation: spin-slow 4s linear infinite; /* same slow spin */
    }
    </style>

    <script>
    function showLogoutLoader() {
        document.getElementById('logout-loader').classList.remove('hidden');
    }
    </script>

</nav>


