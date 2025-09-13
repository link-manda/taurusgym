<aside class="w-64 sticky top-0 self-start" aria-label="Sidebar">
    <div class="overflow-y-auto py-4 px-3 bg-white dark:bg-gray-800 min-h-screen flex flex-col justify-between border-r border-gray-200 dark:border-gray-700">
        <div>
            <a href="{{ route('home') }}" class="flex items-center pl-2.5 mb-5">
                {{-- Logo diganti dengan ikon Google --}}
                <span class="material-symbols-outlined text-indigo-500" style="font-size: 2rem;">bolt</span>
                <span class="self-center text-xl font-semibold whitespace-nowrap dark:text-white ml-2">Taurus Gym</span>
            </a>
            <ul class="space-y-2">
                @php
                function isActive($routeName) {
                return request()->routeIs($routeName) ? 'flex items-center p-2 text-base font-normal text-white rounded-lg bg-indigo-500 dark:bg-indigo-600' : 'flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700';
                }
                @endphp

                @if(Auth::user()->role == 'admin')
                <li>
                    <a href="{{ route('dashboard') }}" class="{{ isActive('dashboard') }}">
                        <span class="material-symbols-outlined">dashboard</span>
                        <span class="ml-3">Dashboard</span>
                    </a>
                </li>
                @endif

                <li class="pt-4 mt-4 space-y-2 border-t border-gray-200 dark:border-gray-700"></li>
                <li>
                    <a href="{{ route('pos.index') }}" class="{{ isActive('pos.index') }}">
                        <span class="material-symbols-outlined">point_of_sale</span>
                        <span class="ml-3">Kasir (POS)</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('members.index') }}" class="{{ isActive('members.*') }}">
                        <span class="material-symbols-outlined">group</span>
                        <span class="ml-3">Manajemen Member</span>
                    </a>
                </li>

                @if(Auth::user()->role == 'admin')
                <li class="pt-4 mt-4 space-y-2 border-t border-gray-200 dark:border-gray-700"></li>
                <li>
                    <a href="{{ route('products.index') }}" class="{{ isActive('products.*') }}">
                        <span class="material-symbols-outlined">inventory_2</span>
                        <span class="ml-3">Manajemen Produk</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('stock.opname') }}" class="{{ isActive('stock.opname') }}">
                        <span class="material-symbols-outlined">fact_check</span>
                        <span class="ml-3">Stock Opname</span>
                    </a>
                </li>
                <li class="pt-4 mt-4 space-y-2 border-t border-gray-200 dark:border-gray-700"></li>
                <li>
                    <a href="{{ route('reports.sales') }}" class="{{ isActive('reports.sales') }}">
                        <span class="material-symbols-outlined">bar_chart</span>
                        <span class="ml-3">Laporan Penjualan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('reports.memberships') }}" class="{{ isActive('reports.memberships') }}">
                        <span class="material-symbols-outlined">badge</span>
                        <span class="ml-3">Laporan Member</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('reports.stock') }}" class="{{ isActive('reports.stock') }}">
                        <span class="material-symbols-outlined">database</span>
                        <span class="ml-3">Laporan Stok</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>

        <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
            <!-- Theme switcher -->
            <div class="flex justify-center mb-4">
                <button @click="darkMode = !darkMode" class="p-2 rounded-full text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none">
                    <span x-show="!darkMode" class="material-symbols-outlined">light_mode</span>
                    <span x-show="darkMode" class="material-symbols-outlined">dark_mode</span>
                </button>
            </div>
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined">logout</span>
                        <span class="ml-3">Log Out</span>
                    </a>
                </form>
            </div>
        </div>
    </div>
</aside>