<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1: Pendapatan Hari Ini -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-indigo-500 bg-opacity-20">
                        <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pendapatan Hari Ini</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">Rp {{ number_format($revenueToday, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            <!-- Card 2: Total Member Aktif -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-500 bg-opacity-20">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Member Aktif</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $activeMembersCount }}</p>
                    </div>
                </div>
            </div>
            <!-- Card 3: Member Baru Bulan Ini -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-500 bg-opacity-20">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Member Baru (Bulan Ini)</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $newMembersThisMonth }}</p>
                    </div>
                </div>
            </div>
            <!-- Card 4: Produk Stok Menipis -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-500 bg-opacity-20">
                        <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Produk Stok Menipis</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $lowStockProductsCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <h3 class="font-semibold text-lg mb-4">Pendapatan 7 Hari Terakhir</h3>
                <div id="salesChart"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartData = @json($chartData);

            // Fungsi untuk mendapatkan warna teks berdasarkan tema
            const getThemeColors = () => {
                return document.documentElement.classList.contains('dark') ? '#9CA3AF' : '#6B7280';
            };

            const options = {
                series: [{
                    name: 'Pendapatan',
                    data: chartData.data
                }],
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        columnWidth: '55%',
                        borderRadius: 4
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: chartData.labels,
                    labels: {
                        style: {
                            colors: getThemeColors()
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Rupiah (Rp)',
                        style: {
                            color: getThemeColors()
                        }
                    },
                    labels: {
                        style: {
                            colors: getThemeColors()
                        },
                        formatter: (val) => "Rp " + new Intl.NumberFormat('id-ID').format(val)
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
                    y: {
                        formatter: (val) => "Rp " + new Intl.NumberFormat('id-ID').format(val)
                    }
                },
                grid: {
                    borderColor: document.documentElement.classList.contains('dark') ? '#374151' : '#E5E7EB'
                }
            };

            const chart = new ApexCharts(document.querySelector("#salesChart"), options);
            chart.render();

            // Gunakan MutationObserver untuk mendeteksi perubahan tema secara andal
            const observer = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    if (mutation.attributeName === 'class') {
                        const isDarkMode = document.documentElement.classList.contains('dark');
                        chart.updateOptions({
                            tooltip: {
                                theme: isDarkMode ? 'dark' : 'light'
                            },
                            grid: {
                                borderColor: isDarkMode ? '#374151' : '#E5E7EB'
                            },
                            xaxis: {
                                labels: {
                                    style: {
                                        colors: getThemeColors()
                                    }
                                }
                            },
                            yaxis: {
                                title: {
                                    style: {
                                        color: getThemeColors()
                                    }
                                },
                                labels: {
                                    style: {
                                        colors: getThemeColors()
                                    }
                                }
                            }
                        });
                    }
                });
            });

            observer.observe(document.documentElement, {
                attributes: true
            });
        });
    </script>
    @endpush
</x-app-layout>