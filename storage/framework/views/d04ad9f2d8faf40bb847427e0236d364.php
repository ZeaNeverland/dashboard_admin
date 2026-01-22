<?php $__env->startSection('title', 'Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" data-aos="fade-up">
    <!-- Page Header -->
    <div class="flex items-center justify-between" data-aos="fade-down">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Analytics</h1>
        <div class="flex items-center space-x-2">
            <button class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </button>
            <select class="px-4 py-2 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors" id="analytics-period">
                <option>Week</option>
                <option>Month</option>
                <option>Year</option>
            </select>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Views Card -->
        <div class="bg-blue-500 p-6 rounded-xl shadow-sm border-0 transition-all card-hover text-white" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium opacity-90">Views</h3>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-3xl font-bold analytics-number">7,265</p>
                    <div class="flex items-center mt-2 text-sm">
                        <span class="font-medium">+11.01%</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visits Card -->
        <div class="bg-gray-800 dark:bg-gray-700 p-6 rounded-xl shadow-sm border-0 transition-all card-hover text-white" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium opacity-90">Visits</h3>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-3xl font-bold analytics-number">3,671</p>
                    <div class="flex items-center mt-2 text-sm">
                        <span class="font-medium">-0.03%</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Users Card -->
        <div class="bg-orange-500 p-6 rounded-xl shadow-2xl border-4 border-orange-600 transition-all duration-300 card-hover hover:scale-105 hover:shadow-3xl text-white" data-aos="zoom-in" data-aos-delay="300" data-aos-duration="600">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-bold">New Users</h3>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-3xl font-bold analytics-number">256</p>
                    <div class="flex items-center mt-2 text-sm">
                        <span class="font-bold">+15.03%</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Users Card -->
        <div class="bg-gray-700 dark:bg-gray-600 p-6 rounded-xl shadow-sm border-0 transition-all card-hover text-white" data-aos="fade-up" data-aos-delay="400">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium opacity-90">Active Users</h3>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-3xl font-bold analytics-number">2,318</p>
                    <div class="flex items-center mt-2 text-sm">
                        <span class="font-medium">+6.08%</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Chart -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all chart-hover">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center space-x-4">
                <button class="analytics-tab active px-4 py-2 text-sm font-medium text-blue-600 border-b-2 border-blue-600 dark:text-blue-400 dark:border-blue-400" data-tab="users">Users</button>
                <button class="analytics-tab px-4 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300" data-tab="projects">Projects</button>
                <button class="analytics-tab px-4 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300" data-tab="status">Operating Status</button>
            </div>
            <select class="px-3 py-1 text-sm bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg">
                <option>Week</option>
                <option>Month</option>
                <option>Year</option>
            </select>
        </div>

        <div class="h-64 relative" id="users-line-chart">
            <svg viewBox="0 0 700 200" class="w-full h-full">
                <!-- Grid lines -->
                <line x1="0" y1="160" x2="700" y2="160" stroke="currentColor" class="text-gray-200 dark:text-gray-700" stroke-width="1" />
                <line x1="0" y1="120" x2="700" y2="120" stroke="currentColor" class="text-gray-200 dark:text-gray-700" stroke-width="1" />
                <line x1="0" y1="80" x2="700" y2="80" stroke="currentColor" class="text-gray-200 dark:text-gray-700" stroke-width="1" />
                <line x1="0" y1="40" x2="700" y2="40" stroke="currentColor" class="text-gray-200 dark:text-gray-700" stroke-width="1" />

                <!-- Main line with smooth curve -->
                <path d="M 50,120 C 80,115 110,125 150,110 C 190,95 220,85 250,60 C 280,50 310,55 350,45 C 390,40 420,70 460,65 C 500,60 530,50 570,80 C 610,90 640,75 680,70"
                      fill="none" stroke="#8B5CF6" stroke-width="3" class="line-animate" />

                <!-- Interactive points -->
                <circle cx="50" cy="120" r="6" fill="#8B5CF6" class="analytics-point" data-value="1,850" data-month="Jan" />
                <circle cx="150" cy="110" r="6" fill="#8B5CF6" class="analytics-point" data-value="2,100" data-month="Feb" />
                <circle cx="250" cy="60" r="6" fill="#8B5CF6" class="analytics-point" data-value="3,200" data-month="Mar" />
                <circle cx="350" cy="45" r="6" fill="#8B5CF6" class="analytics-point" data-value="3,580" data-month="Apr" />
                <circle cx="460" cy="65" r="6" fill="#8B5CF6" class="analytics-point" data-value="2,950" data-month="May" />
                <circle cx="570" cy="80" r="6" fill="#8B5CF6" class="analytics-point" data-value="2,680" data-month="Jun" />
            </svg>

            <!-- Tooltip -->
            <div id="analytics-tooltip" class="absolute hidden bg-gray-900 dark:bg-gray-700 text-white text-xs rounded-lg px-3 py-2 pointer-events-none z-10 shadow-lg">
                <div class="font-semibold" id="analytics-tooltip-month"></div>
                <div id="analytics-tooltip-value"></div>
            </div>
        </div>

        <div class="flex justify-between mt-4 text-xs text-gray-500 dark:text-gray-400">
            <span>Jan</span>
            <span>Feb</span>
            <span>Mar</span>
            <span>Apr</span>
            <span>May</span>
            <span>Jun</span>
        </div>
    </div>

    <!-- Device Traffic & Location Traffic Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Device Traffic -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all chart-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Device Traffic</h3>
                <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
                    </svg>
                </button>
            </div>

            <div class="relative h-64" id="device-bar-chart">
                <svg viewBox="0 0 350 180" class="w-full h-full">
                    <!-- Grid lines -->
                    <line x1="0" y1="180" x2="350" y2="180" stroke="#E5E7EB" stroke-width="1" />
                    <line x1="0" y1="135" x2="350" y2="135" stroke="#E5E7EB" stroke-width="1" />
                    <line x1="0" y1="90" x2="350" y2="90" stroke="#E5E7EB" stroke-width="1" />
                    <line x1="0" y1="45" x2="350" y2="45" stroke="#E5E7EB" stroke-width="1" />
                    <line x1="0" y1="0" x2="350" y2="0" stroke="#E5E7EB" stroke-width="1" />
                    
                    <!-- Bars with animation -->
                    <rect x="20" y="110" width="35" height="70" fill="#E5E7EB" rx="4" class="device-bar" data-device="Linux" data-value="890" />
                    <rect x="70" y="90" width="35" height="90" fill="#E5E7EB" rx="4" class="device-bar" data-device="Mac" data-value="1,240" />
                    <rect x="120" y="70" width="35" height="110" fill="#E5E7EB" rx="4" class="device-bar" data-device="iOS" data-value="1,580" />
                    <rect x="170" y="20" width="35" height="160" fill="#3B82F6" rx="4" class="device-bar active-bar" data-device="Windows" data-value="3,420" />
                    <rect x="220" y="60" width="35" height="120" fill="#E5E7EB" rx="4" class="device-bar" data-device="Android" data-value="1,860" />
                    <rect x="270" y="100" width="35" height="80" fill="#E5E7EB" rx="4" class="device-bar" data-device="Other" data-value="1,050" />

                    <!-- Labels -->
                    <text x="37" y="195" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Linux</text>
                    <text x="87" y="195" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Mac</text>
                    <text x="137" y="195" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">iOS</text>
                    <text x="187" y="195" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Windows</text>
                    <text x="237" y="195" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Android</text>
                    <text x="287" y="195" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Other</text>

                    <!-- Percentage label for active bar -->
                    <text x="187" y="15" font-size="14" fill="white" text-anchor="middle" font-weight="bold">24.3%</text>
                </svg>

                <!-- Tooltip -->
                <div id="device-bar-tooltip" class="absolute hidden bg-gray-900 dark:bg-gray-700 text-white text-xs rounded-lg px-3 py-2 pointer-events-none z-10 shadow-lg">
                    <div class="font-semibold" id="device-tooltip-name"></div>
                    <div id="device-tooltip-value"></div>
                </div>
            </div>
        </div>

        <!-- Location Traffic -->
        <div class="bg-white dark:from-gray-800 dark:to-gray-900 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all chart-hover" data-aos="fade-left" data-aos-delay="100">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-blue-500 rounded-lg shadow-sm">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Location Traffic</h3>
                </div>
                <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:rotate-90 transition-transform">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <!-- Left column - Countries -->
                <div class="space-y-2 text-sm">
                    <div class="location-item flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:from-blue-900/30 dark:hover:to-blue-800/30 cursor-pointer transition-all duration-300 hover:shadow-sm border border-transparent hover:border-gray-200 dark:hover:border-blue-800" data-country="US" data-value="2,450">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-6 bg-gradient-to-br from-blue-600 to-red-600 rounded shadow-sm flex items-center justify-center">
                                <span class="text-white text-xs font-bold">🇺🇸</span>
                            </div>
                            <span class="text-gray-800 dark:text-gray-200 font-semibold">US</span>
                        </div>
                        <span class="text-blue-600 dark:text-blue-400 font-bold">2,450</span>
                    </div>
                    <div class="location-item flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:from-red-900/30 dark:hover:to-red-800/30 cursor-pointer transition-all duration-300 hover:shadow-sm border border-transparent hover:border-gray-200 dark:hover:border-red-800" data-country="Canada" data-value="1,120">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-6 bg-gradient-to-br from-red-500 to-red-700 rounded shadow-sm flex items-center justify-center">
                                <span class="text-white text-xs font-bold">🇨🇦</span>
                            </div>
                            <span class="text-gray-800 dark:text-gray-200 font-semibold">Canada</span>
                        </div>
                        <span class="text-red-600 dark:text-red-400 font-bold">1,120</span>
                    </div>
                    <div class="location-item flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:from-green-900/30 dark:hover:to-green-800/30 cursor-pointer transition-all duration-300 hover:shadow-sm border border-transparent hover:border-gray-200 dark:hover:border-green-800" data-country="Mexico" data-value="890">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-6 bg-gradient-to-br from-green-500 to-red-600 rounded shadow-sm flex items-center justify-center">
                                <span class="text-white text-xs font-bold">🇲🇽</span>
                            </div>
                            <span class="text-gray-800 dark:text-gray-200 font-semibold">Mexico</span>
                        </div>
                        <span class="text-green-600 dark:text-green-400 font-bold">890</span>
                    </div>
                    <div class="location-item flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:from-red-900/30 dark:hover:to-yellow-800/30 cursor-pointer transition-all duration-300 hover:shadow-sm border border-transparent hover:border-gray-200 dark:hover:border-red-800" data-country="China" data-value="1,580">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-6 bg-gradient-to-br from-red-600 to-yellow-500 rounded shadow-sm flex items-center justify-center">
                                <span class="text-white text-xs font-bold">🇨🇳</span>
                            </div>
                            <span class="text-gray-800 dark:text-gray-200 font-semibold">China</span>
                        </div>
                        <span class="text-red-600 dark:text-red-400 font-bold">1,580</span>
                    </div>
                    <div class="location-item flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:from-red-900/30 dark:hover:to-gray-800/30 cursor-pointer transition-all duration-300 hover:shadow-sm border border-transparent hover:border-gray-200 dark:hover:border-red-800" data-country="Japan" data-value="980">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-6 bg-gradient-to-br from-white to-red-600 rounded shadow-sm flex items-center justify-center border border-gray-300">
                                <span class="text-red-600 text-xs font-bold">🇯🇵</span>
                            </div>
                            <span class="text-gray-800 dark:text-gray-200 font-semibold">Japan</span>
                        </div>
                        <span class="text-red-600 dark:text-red-400 font-bold">980</span>
                    </div>
                    <div class="location-item flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:from-blue-900/30 dark:hover:to-red-800/30 cursor-pointer transition-all duration-300 hover:shadow-sm border border-transparent hover:border-gray-200 dark:hover:border-blue-800" data-country="Australia" data-value="650">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-6 bg-gradient-to-br from-blue-600 to-blue-800 rounded shadow-sm flex items-center justify-center">
                                <span class="text-white text-xs font-bold">🇦🇺</span>
                            </div>
                            <span class="text-gray-800 dark:text-gray-200 font-semibold">Australia</span>
                        </div>
                        <span class="text-blue-600 dark:text-blue-400 font-bold">650</span>
                    </div>
                </div>

                <!-- World Map Placeholder -->
                <div class="col-span-2 bg-gray-50 dark:from-gray-700/50 dark:to-blue-900/30 rounded-xl flex items-center justify-center relative overflow-hidden border border-gray-200 dark:border-blue-800/30">
                    <svg viewBox="0 0 400 200" class="w-full h-full">
                        <!-- Simplified world map with more detail -->
                        <path d="M50,80 L80,70 L120,75 L140,85 L160,80 L180,90 L200,85 L220,95 L240,90 L260,100 L280,95 L300,105 L320,100 L340,110 L360,105 L380,115"
                              fill="none" stroke="#60A5FA" stroke-width="2" opacity="0.4"/>

                        <!-- Location markers with pulse animation -->
                        <g class="location-marker" data-aos="zoom-in" data-aos-delay="200">
                            <circle cx="100" cy="75" r="8" fill="#3B82F6" opacity="0.3" class="pulse-ring" />
                            <circle cx="100" cy="75" r="5" fill="#3B82F6" class="location-dot" />
                            <text x="100" y="65" font-size="12" fill="#1F2937" text-anchor="middle" font-weight="bold">US</text>
                        </g>

                        <g class="location-marker" data-aos="zoom-in" data-aos-delay="400">
                            <circle cx="200" cy="90" r="8" fill="#EF4444" opacity="0.3" class="pulse-ring" style="animation-delay: 0.5s" />
                            <circle cx="200" cy="90" r="5" fill="#EF4444" class="location-dot" />
                            <text x="200" y="80" font-size="12" fill="#1F2937" text-anchor="middle" font-weight="bold">China</text>
                        </g>

                        <g class="location-marker" data-aos="zoom-in" data-aos-delay="600">
                            <circle cx="300" cy="105" r="8" fill="#10B981" opacity="0.3" class="pulse-ring" style="animation-delay: 1s" />
                            <circle cx="300" cy="105" r="5" fill="#10B981" class="location-dot" />
                            <text x="300" y="95" font-size="12" fill="#1F2937" text-anchor="middle" font-weight="bold">Australia</text>
                        </g>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Traffic -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all chart-hover">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-red-500">Product Traffic</h3>
            <div class="flex items-center space-x-3">
                <button class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">+ All</button>
                <button class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">+ SnowUi</button>
                <button class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">+ Dashboard</button>
                <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="h-64">
            <svg viewBox="0 0 800 200" class="w-full h-full">
                <!-- Grid lines -->
                <line x1="0" y1="200" x2="800" y2="200" stroke="#E5E7EB" stroke-width="1" />
                <line x1="0" y1="150" x2="800" y2="150" stroke="#E5E7EB" stroke-width="1" />
                <line x1="0" y1="100" x2="800" y2="100" stroke="#E5E7EB" stroke-width="1" />
                <line x1="0" y1="50" x2="800" y2="50" stroke="#E5E7EB" stroke-width="1" />
                <line x1="0" y1="0" x2="800" y2="0" stroke="#E5E7EB" stroke-width="1" />
                
                <!-- Multiple thin bars representing product traffic -->
                <g class="product-bars">
                    <!-- January -->
                    <rect x="20" y="120" width="3" height="80" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="28" y="100" width="3" height="100" fill="#EF4444" />
                    <rect x="36" y="90" width="3" height="110" fill="#1F2937" class="dark:fill-gray-300" />

                    <!-- February -->
                    <rect x="80" y="110" width="3" height="90" fill="#EF4444" />
                    <rect x="88" y="95" width="3" height="105" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="96" y="85" width="3" height="115" fill="#EF4444" />
                    <rect x="104" y="100" width="3" height="100" fill="#1F2937" class="dark:fill-gray-300" />

                    <!-- March -->
                    <rect x="148" y="105" width="3" height="95" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="156" y="90" width="3" height="110" fill="#EF4444" />
                    <rect x="164" y="80" width="3" height="120" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="172" y="95" width="3" height="105" fill="#EF4444" />

                    <!-- April -->
                    <rect x="216" y="100" width="3" height="100" fill="#EF4444" />
                    <rect x="224" y="85" width="3" height="115" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="232" y="75" width="3" height="125" fill="#EF4444" />
                    <rect x="240" y="65" width="3" height="135" fill="#1F2937" class="dark:fill-gray-300" />

                    <!-- May -->
                    <rect x="284" y="70" width="3" height="130" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="292" y="60" width="3" height="140" fill="#EF4444" />
                    <rect x="300" y="50" width="3" height="150" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="308" y="65" width="3" height="135" fill="#EF4444" />

                    <!-- June -->
                    <rect x="352" y="80" width="3" height="120" fill="#EF4444" />
                    <rect x="360" y="70" width="3" height="130" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="368" y="85" width="3" height="115" fill="#EF4444" />
                    <rect x="376" y="75" width="3" height="125" fill="#1F2937" class="dark:fill-gray-300" />

                    <!-- July -->
                    <rect x="420" y="90" width="3" height="110" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="428" y="80" width="3" height="120" fill="#EF4444" />
                    <rect x="436" y="95" width="3" height="105" fill="#1F2937" class="dark:fill-gray-300" />

                    <!-- August -->
                    <rect x="480" y="85" width="3" height="115" fill="#EF4444" />
                    <rect x="488" y="75" width="3" height="125" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="496" y="90" width="3" height="110" fill="#EF4444" />
                    <rect x="504" y="100" width="3" height="100" fill="#1F2937" class="dark:fill-gray-300" />

                    <!-- September -->
                    <rect x="548" y="70" width="3" height="130" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="556" y="60" width="3" height="140" fill="#EF4444" />
                    <rect x="564" y="55" width="3" height="145" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="572" y="65" width="3" height="135" fill="#EF4444" />

                    <!-- October -->
                    <rect x="616" y="80" width="3" height="120" fill="#EF4444" />
                    <rect x="624" y="75" width="3" height="125" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="632" y="85" width="3" height="115" fill="#EF4444" />

                    <!-- November -->
                    <rect x="676" y="95" width="3" height="105" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="684" y="90" width="3" height="110" fill="#EF4444" />
                    <rect x="692" y="100" width="3" height="100" fill="#1F2937" class="dark:fill-gray-300" />

                    <!-- December -->
                    <rect x="736" y="105" width="3" height="95" fill="#EF4444" />
                    <rect x="744" y="110" width="3" height="90" fill="#1F2937" class="dark:fill-gray-300" />
                    <rect x="752" y="115" width="3" height="85" fill="#EF4444" />
                </g>

                <!-- Month labels -->
                <text x="35" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Jan</text>
                <text x="95" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Feb</text>
                <text x="165" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Mar</text>
                <text x="230" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Apr</text>
                <text x="295" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">May</text>
                <text x="365" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Jun</text>
                <text x="430" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Jul</text>
                <text x="495" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Aug</text>
                <text x="560" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Sep</text>
                <text x="625" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Oct</text>
                <text x="685" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Nov</text>
                <text x="745" y="220" font-size="11" fill="currentColor" class="text-gray-600 dark:text-gray-400" text-anchor="middle">Dec</text>
            </svg>
        </div>
    </div>

    <!-- Projects Table -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 transition-all">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-cyan-500">Projects</h3>
            <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
                </svg>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600 dark:text-gray-400">Manager</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600 dark:text-gray-400">Date</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600 dark:text-gray-400">Amount</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600 dark:text-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors project-row">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                                    BW
                                </div>
                                <span class="text-gray-900 dark:text-white font-medium">ByeWind</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-gray-700 dark:text-gray-300">Jun 24, 2024</td>
                        <td class="py-4 px-4 text-gray-900 dark:text-white font-medium">$94,200</td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400">In Progress</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors project-row">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                                    NC
                                </div>
                                <span class="text-gray-900 dark:text-white font-medium">Natal Craig</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-gray-700 dark:text-gray-300">Mar 19, 2026</td>
                        <td class="py-4 px-4 text-gray-900 dark:text-white font-medium">$88,100</td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">Complete</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors project-row">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                                    DC
                                </div>
                                <span class="text-gray-900 dark:text-white font-medium">Drew Cano</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-gray-700 dark:text-gray-300">Nov 10, 2024</td>
                        <td class="py-4 px-4 text-gray-900 dark:text-white font-medium">$149,100</td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">Pending</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors project-row">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                                    OD
                                </div>
                                <span class="text-gray-900 dark:text-white font-medium">Orlando Diggs</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-gray-700 dark:text-gray-300">Dec 29, 2024</td>
                        <td class="py-4 px-4 text-gray-900 dark:text-white font-medium">$93,600</td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400">Approved</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors project-row">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-pink-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                                    AL
                                </div>
                                <span class="text-gray-900 dark:text-white font-medium">Andi Lane</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-gray-700 dark:text-gray-300">Jul 25, 2024</td>
                        <td class="py-4 px-4 text-gray-900 dark:text-white font-medium">$92,600</td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-400">Rejected</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.line-animate {
    stroke-dasharray: 1000;
    stroke-dashoffset: 1000;
    animation: draw 2s ease-out forwards;
}

@keyframes draw {
    to {
        stroke-dashoffset: 0;
    }
}

.pulse-animation {
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
        r: 4;
    }
    50% {
        opacity: 0.5;
        r: 6;
    }
}

.analytics-point {
    cursor: pointer;
    transition: all 0.2s ease;
}

.analytics-point:hover {
    r: 8;
    fill: #6366F1;
}

.device-bar {
    cursor: pointer;
    transition: all 0.3s ease;
}

.device-bar:hover {
    opacity: 0.7;
    transform: translateY(-2px);
}

.project-row {
    cursor: pointer;
}

.analytics-tab {
    cursor: pointer;
    transition: all 0.2s ease;
    border-bottom: 2px solid transparent;
}

.analytics-tab.active {
    color: #3B82F6;
    border-bottom-color: #3B82F6;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\probook\Desktop\laragon\www\dashboard-app\resources\views/analytics.blade.php ENDPATH**/ ?>