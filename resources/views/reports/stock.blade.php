<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Laporan Stok Produk') }}
        </h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">

            {{-- Search Form --}}
            <form method="GET" action="{{ route('reports.stock') }}" class="mb-6">
                <div class="flex items-center gap-4">
                    <div class="flex-grow">
                        <label for="search" class="sr-only">Cari</label>
                        <input type="text" name="search" id="search" value="{{ $search }}" placeholder="Cari produk berdasarkan nama atau SKU..." class="block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                    </div>
                    <div>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">Cari</button>
                    </div>
                </div>
            </form>

            {{-- Total Nilai Inventaris --}}
            <div class="mb-4">
                <p class="text-lg font-semibold">Total Nilai Inventaris (Harga Beli):
                    <span class="text-indigo-600 dark:text-indigo-400">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</span>
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            @php
                            function sortable_header($label, $column, $sortBy, $sortDirection) {
                            $direction = ($sortBy === $column && $sortDirection === 'asc') ? 'desc' : 'asc';
                            $arrow = $sortBy === $column ? ($sortDirection === 'asc' ? '▲' : '▼') : '';
                            $url = request()->fullUrlWithQuery(['sortBy' => $column, 'sortDirection' => $direction]);
                            return '<a href="' . $url . '" class="flex items-center gap-2">' . $label . ' ' . $arrow . '</a>';
                            }
                            @endphp
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{!! sortable_header('SKU', 'sku', $sortBy, $sortDirection) !!}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{!! sortable_header('Nama Produk', 'name', $sortBy, $sortDirection) !!}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{!! sortable_header('Harga Beli', 'purchase_price', $sortBy, $sortDirection) !!}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{!! sortable_header('Harga Jual', 'selling_price', $sortBy, $sortDirection) !!}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{!! sortable_header('Stok', 'quantity', $sortBy, $sortDirection) !!}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($products as $product)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">{{ $product->sku }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $product->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ $product->quantity }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                Tidak ada produk ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $products->withQueryString()->links() }}
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <a href="{{ route('reports.stock.export', array_merge(request()->query(), ['type' => 'pdf'])) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Export PDF
                </a>
            </div>
        </div>
    </div>
</x-app-layout>