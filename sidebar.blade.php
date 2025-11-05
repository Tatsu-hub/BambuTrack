<aside id="sidebar" class="fixed top-20 left-0 z-40 w-64 h-[calc(100vh-4rem)] bg-green-700 border-r border-green-600 flex flex-col">
    <div class="flex-1 overflow-y-auto px-4 pt-4 pb-6 text-white space-y-5">
        <ul class="space-y-3">

            <!-- Dashboard -->
            <li class="mt-6">
                <a href="{{ route('projectleader.dashboard') }}" class="flex items-center p-2 rounded-lg hover:bg-green-700 hover:text-white transition-colors duration-200">
                    <i class="fas fa-tachometer-alt w-6 h-6 mr-3"></i>
                    <span class="text-[18px]">Dashboard</span>
                </a>
            </li>


            <!-- Bamboo Management -->
            <li class="mt-6">
                <button type="button" class="flex items-center w-full p-4 rounded-lg hover:bg-green-700 hover:text-white transition-colors duration-200" data-collapse-toggle="bambooMenu">
                    <i class="fas fa-leaf w-6 h-6 mr-3"></i>
                    <span class="text-[17px] flex-1 text-left">Bamboo Management</span>
                    <svg class="w-4 h-4 transition-transform" data-accordion-icon fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <ul id="bambooMenu" class="hidden space-y-3 pl-9">
                    <li>
                        <a href="{{ route('projectleader.bamboolist') }}" class="flex items-center p-2 text-[15px] rounded-lg hover:bg-green-700 hover:text-white transition-colors duration-200">
                            <i class="fas fa-list w-4 h-4 mr-2"></i> List of Bamboo
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('projectleader.growth-monitoring') }}" class="flex items-center p-2 text-[15px] rounded-lg hover:bg-green-700 hover:text-white transition-colors duration-200">
                            <i class="fas fa-chart-line w-4 h-4 mr-2"></i> Growth Monitoring
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('projectleader.geotagged') }}" class="flex items-center p-2 text-[15px] rounded-lg hover:bg-green-700 hover:text-white transition-colors duration-200">
                            <i class="fas fa-map-marker-alt w-4 h-4 mr-2"></i> Geotagged Locations
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Supplied Monitoring -->
            <li class="mt-6">
                <button type="button" class="flex items-center w-full p-4 rounded-lg hover:bg-green-700 hover:text-white transition-colors duration-200" data-collapse-toggle="productionMenu">
                    <i class="fas fa-industry w-6 h-6 mr-3"></i>
                    <span class="text-[17px] flex-1 text-left">Supply</span>
                    <svg class="w-4 h-4 transition-transform" data-accordion-icon fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <ul id="productionMenu" class="hidden space-y-3 pl-9">
                    <li>
                        <a href="{{ route('projectleader.supply') }}" class="flex items-center p-2 text-[15px] rounded-lg hover:bg-green-700 hover:text-white transition-colors duration-200">
                            <i class="fas fa-seedling w-4 h-4 mr-2"></i> Supplied Bamboo
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('projectleader.inventory') }}" class="flex items-center p-2 text-[15px] rounded-lg hover:bg-green-700 hover:text-white transition-colors duration-200">
                            <i class="fas fa-box-open w-4 h-4 mr-2"></i> Inventory
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('projectleader.species') }}" class="flex items-center p-2 text-[15px] rounded-lg hover:bg-green-700">
                            <i class="fas fa-list w-4 h-4 mr-2"></i> List of Species
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('projectleader.locations') }}" class="flex items-center p-2 text-[15px] rounded-lg hover:bg-green-700">
                            <i class="fas fa-map-marker-alt w-4 h-4 mr-2"></i> Area
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
    <div class="px-4 py-5 bg-green-900 text-white text-[15px] border-t border-green-600">
        <div class="text-white-400">Logged in as:</div>
        <div class="font-semibold">Project Leader</div>
    </div>
</aside>
<!-- Loader Overlay -->
<div id="page-loader" class="hidden fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
    <img src="{{ asset('assets/img/logo.png') }}" 
         alt="Loading Logo" 
         class="w-32 h-32 rounded-full animate-spin-slow">
</div>


<!-- Custom Animation -->
<style>
@keyframes spin-slow {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin-slow {
  animation: spin-slow 8s linear infinite;
}
</style>

<!-- Script -->
<script>
    // For sidebar links
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', function () {
            document.getElementById('page-loader').classList.remove('hidden');
        });
    });

    // For submenu toggle buttons
    document.querySelectorAll('.sidebar-toggle').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('page-loader').classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('page-loader').classList.add('hidden');
            }, 700); // hide after 0.7s
        });
    });
</script>


