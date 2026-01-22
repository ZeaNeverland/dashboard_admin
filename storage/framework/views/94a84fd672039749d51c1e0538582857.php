<?php $__env->startSection('title', 'Dashboard Overview'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" data-aos="fade-up">
    <!-- Page Header -->
    <div class="flex items-center justify-between" data-aos="fade-down">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Overview</h1>
        <div class="flex items-center space-x-2">
            <select class="px-4 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                <option>Today</option>
                <option>This Week</option>
                <option>This Month</option>
                <option>This Year</option>
            </select>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Views Card -->
        <div class="bg-purple-50 dark:bg-purple-900/20 p-6 rounded-xl shadow-sm border border-purple-100 dark:border-purple-800/50 transition-all card-hover" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Views</h3>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">7,265</p>
                    <div class="flex items-center mt-2 text-sm">
                        <span class="text-gray-700 dark:text-gray-300 font-medium">+11.01%</span>
                        <svg class="w-4 h-4 ml-1 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visits Card -->
        <div class="bg-blue-50 dark:bg-blue-900/20 p-6 rounded-xl shadow-sm border border-blue-100 dark:border-blue-800/50 transition-all card-hover" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Visits</h3>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">5,671</p>
                    <div class="flex items-center mt-2 text-sm">
                        <span class="text-gray-700 dark:text-gray-300 font-medium">-0.03%</span>
                        <svg class="w-4 h-4 ml-1 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Users Card -->
        <div class="bg-purple-50 dark:bg-purple-900/20 p-6 rounded-xl shadow-sm border border-purple-100 dark:border-purple-800/50 transition-all card-hover" data-aos="fade-up" data-aos-delay="300">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">New Users</h3>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">156</p>
                    <div class="flex items-center mt-2 text-sm">
                        <span class="text-gray-700 dark:text-gray-300 font-medium">+15.03%</span>
                        <svg class="w-4 h-4 ml-1 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Users Card -->
        <div class="bg-purple-50 dark:bg-purple-900/20 p-6 rounded-xl shadow-sm border border-purple-100 dark:border-purple-800/50 transition-all card-hover" data-aos="fade-up" data-aos-delay="400">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Active Users</h3>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">2,518</p>
                    <div class="flex items-center mt-2 text-sm">
                        <span class="text-gray-700 dark:text-gray-300 font-medium">+6.08%</span>
                        <svg class="w-4 h-4 ml-1 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Total Users Chart -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all chart-hover chart-section">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Total Users</h3>
                <div class="flex items-center space-x-4 text-sm">
                    <button class="text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white px-3 py-1 rounded transition-all duration-200 hover:bg-gray-100 dark:hover:bg-gray-700">Total Projects</button>
                    <button class="text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white px-3 py-1 rounded transition-all duration-200 hover:bg-gray-100 dark:hover:bg-gray-700">Operating Status</button>
                </div>
            </div>
            <div class="flex items-center space-x-4 mb-4">
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 bg-gray-800 dark:bg-gray-300 rounded-full"></span>
                    <span class="text-sm text-gray-600 dark:text-gray-400">This year</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 bg-gray-300 dark:bg-gray-600 rounded-full border-2 border-gray-400"></span>
                    <span class="text-sm text-gray-600 dark:text-gray-400">Last year</span>
                </div>
            </div>
            <div class="h-64 flex items-end justify-between space-x-2 relative" id="total-users-chart">
                <svg viewBox="0 0 600 200" class="w-full h-full">
                    <!-- Grid lines -->
                    <line x1="0" y1="160" x2="600" y2="160" stroke="currentColor" class="text-gray-200 dark:text-gray-700" stroke-width="1" />
                    <line x1="0" y1="120" x2="600" y2="120" stroke="currentColor" class="text-gray-200 dark:text-gray-700" stroke-width="1" />
                    <line x1="0" y1="80" x2="600" y2="80" stroke="currentColor" class="text-gray-200 dark:text-gray-700" stroke-width="1" />
                    <line x1="0" y1="40" x2="600" y2="40" stroke="currentColor" class="text-gray-200 dark:text-gray-700" stroke-width="1" />

                    <!-- This year line -->
                    <polyline fill="none" stroke="currentColor" class="text-gray-800 dark:text-gray-300" stroke-width="3"
                        points="50,140 100,130 150,135 200,110 250,90 300,70 350,75 400,65 450,80 500,70 550,60" />

                    <!-- Last year line (dashed) -->
                    <polyline fill="none" stroke="currentColor" class="text-gray-400 dark:text-gray-600" stroke-width="2" stroke-dasharray="5,5"
                        points="50,160 100,150 150,155 200,135 250,120 300,110 350,115 400,105 450,120 500,115 550,110" />

                    <!-- Invisible hover areas for tooltips -->
                    <circle cx="50" cy="140" r="15" fill="transparent" class="chart-point" data-value="1,250" data-month="Jan" style="cursor: pointer;" />
                    <circle cx="100" cy="130" r="15" fill="transparent" class="chart-point" data-value="1,450" data-month="Feb" style="cursor: pointer;" />
                    <circle cx="150" cy="135" r="15" fill="transparent" class="chart-point" data-value="1,380" data-month="Mar" style="cursor: pointer;" />
                    <circle cx="200" cy="110" r="15" fill="transparent" class="chart-point" data-value="1,850" data-month="Apr" style="cursor: pointer;" />
                    <circle cx="250" cy="90" r="15" fill="transparent" class="chart-point" data-value="2,320" data-month="May" style="cursor: pointer;" />
                    <circle cx="300" cy="70" r="15" fill="transparent" class="chart-point" data-value="2,680" data-month="Jun" style="cursor: pointer;" />
                    <circle cx="350" cy="75" r="15" fill="transparent" class="chart-point" data-value="2,590" data-month="Jul" style="cursor: pointer;" />
                </svg>

                <!-- Tooltip -->
                <div id="chart-tooltip" class="absolute hidden bg-gray-900 dark:bg-gray-700 text-white text-xs rounded-lg px-3 py-2 pointer-events-none transition-all duration-200 z-10 shadow-lg">
                    <div class="font-semibold" id="tooltip-month"></div>
                    <div id="tooltip-value"></div>
                </div>
            </div>
            <div class="flex justify-between mt-4 text-xs text-gray-500 dark:text-gray-400">
                <span>Jan</span>
                <span>Feb</span>
                <span>Mar</span>
                <span>Apr</span>
                <span>May</span>
                <span>Jun</span>
                <span>Jul</span>
            </div>
        </div>

        <!-- Traffic by Website -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all chart-hover chart-section">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-6">Traffic by Website</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-700 dark:text-gray-300">Google</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-32 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-full bg-blue-500 progress-bar-animation" style="--progress-width: 85%"></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-700 dark:text-gray-300">YouTube</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-32 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-full bg-red-500 progress-bar-animation" style="--progress-width: 70%"></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-700 dark:text-gray-300">Instagram</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-32 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-full bg-pink-500 progress-bar-animation" style="--progress-width: 60%"></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-700 dark:text-gray-300">Pinterest</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-32 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-full bg-red-600 progress-bar-animation" style="--progress-width: 75%"></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-700 dark:text-gray-300">Facebook</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-32 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-full bg-blue-600 progress-bar-animation" style="--progress-width: 50%"></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-700 dark:text-gray-300">Twitter</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-32 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-full bg-cyan-500 progress-bar-animation" style="--progress-width: 65%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Traffic by Device -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all chart-hover chart-section traffic-by-device-container">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-6">Traffic by Device</h3>
            <div class="flex items-center justify-center h-64 bar-chart-container chart-container relative" id="device-chart">
                <svg viewBox="0 0 200 120" class="w-full max-w-md">
                    <!-- Bar chart bars with hover -->
                    <rect x="10" y="60" width="20" height="60" fill="#60A5FA" rx="2" class="bar-hover" data-device="Linux" data-value="1,245" style="cursor: pointer;" />
                    <rect x="40" y="30" width="20" height="90" fill="#34D399" rx="2" class="bar-hover" data-device="Mac" data-value="2,580" style="cursor: pointer;" />
                    <rect x="70" y="10" width="20" height="110" fill="#1F2937" rx="2" class="bar-hover" data-device="iOS" data-value="3,420" style="cursor: pointer;" />
                    <rect x="100" y="35" width="20" height="85" fill="#60A5FA" rx="2" class="bar-hover" data-device="Windows" data-value="2,360" style="cursor: pointer;" />
                    <rect x="130" y="50" width="20" height="70" fill="#A78BFA" rx="2" class="bar-hover" data-device="Android" data-value="1,890" style="cursor: pointer;" />
                    <rect x="160" y="40" width="20" height="80" fill="#34D399" rx="2" class="bar-hover" data-device="Other" data-value="2,150" style="cursor: pointer;" />

                    <!-- Labels -->
                    <text x="20" y="135" font-size="8" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Linux</text>
                    <text x="50" y="135" font-size="8" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Mac</text>
                    <text x="80" y="135" font-size="8" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">iOS</text>
                    <text x="110" y="135" font-size="8" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Windows</text>
                    <text x="140" y="135" font-size="8" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Android</text>
                    <text x="170" y="135" font-size="8" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Other</text>
                </svg>

                <!-- Tooltip for bar chart -->
                <div id="bar-tooltip" class="absolute hidden bg-gray-900 dark:bg-gray-700 text-white text-xs rounded-lg px-3 py-2 pointer-events-none transition-all duration-200 z-10 shadow-lg">
                    <div class="font-semibold" id="bar-tooltip-device"></div>
                    <div id="bar-tooltip-value"></div>
                </div>
            </div>
        </div>

        <!-- Traffic by Location -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all chart-hover chart-section traffic-by-location-container">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-6">Traffic by Location</h3>
            <div class="flex items-center justify-between h-64 bar-chart-container chart-container">
                <!-- Donut Chart -->
                <div class="w-48 h-48">
                    <svg viewBox="0 0 100 100" class="transform -rotate-90">
                        <!-- United States -->
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#1F2937" stroke-width="20"
                            stroke-dasharray="130 300" class="dark:stroke-gray-300" />
                        <!-- Canada -->
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#60A5FA" stroke-width="20"
                            stroke-dasharray="57 300" stroke-dashoffset="-130" />
                        <!-- Mexico -->
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#A78BFA" stroke-width="20"
                            stroke-dasharray="35 300" stroke-dashoffset="-187" />
                        <!-- Other -->
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#D1D5DB" stroke-width="20"
                            stroke-dasharray="28 300" stroke-dashoffset="-222" class="dark:stroke-gray-600" />
                    </svg>
                </div>

                <!-- Legend -->
                <div class="flex-1 ml-8 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 bg-gray-800 dark:bg-gray-300 rounded-full"></span>
                            <span class="text-sm text-gray-700 dark:text-gray-300">United States</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 dark:text-white">52.1%</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Canada</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 dark:text-white">22.8%</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 bg-purple-500 rounded-full"></span>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Mexico</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 dark:text-white">13.9%</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 bg-gray-300 dark:bg-gray-600 rounded-full"></span>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Other</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 dark:text-white">11.2%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Marketing & SEO Section -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all chart-hover chart-section">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Marketing & SEO</h3>
        <div class="h-32 bg-gradient-to-r from-blue-100 to-purple-100 dark:from-blue-900/20 dark:to-purple-900/20 rounded-lg flex items-center justify-center">
            <p class="text-gray-500 dark:text-gray-400">Chart content here</p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\probook\Desktop\laragon\www\dashboard-app\resources\views/dashboard.blade.php ENDPATH**/ ?>