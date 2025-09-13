<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Stock Opname') }}
        </h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

            @if (session()->has('success'))
            <div class="mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                {{ session('success') }}
            </div>
            @endif
            @if (session()->has('error'))
            <div class="mb-4 p-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
                {{ session('error') }}
            </div>
            @endif

            <div class="mb-4">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari produk berdasarkan nama atau SKU..." class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            </div>

            <form wire:submit.prevent="processOpname">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider cursor-pointer" wire:click="sortBy('name')">
                                    <span class="flex items-center gap-2">
                                        Produk @if($sortBy === 'name') {{ $sortDirection === 'asc' ? '▲' : '▼' }} @endif
                                    </span>
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Stok Sistem</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Stok Fisik</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Selisih</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($products as $product)
                            <tr>
                                <td class="px-6 py-4 text-gray-800 dark:text-gray-100 whitespace-nowrap">
                                    <div class="text-sm font-medium">{{ $product->name }}</div>
                                    <div class="text-sm">{{ $product->sku }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-800 dark:text-gray-100 whitespace-nowrap text-sm">{{ $product->quantity }}</td>
                                <td class="px-6 py-4 text-gray-800 dark:text-gray-100 whitespace-nowrap">
                                    <input type="number" wire:model.live="physicalCounts.{{ $product->id }}" class="w-24 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                </td>
                                <td class="px-6 py-4 text-gray-800 dark:text-gray-100 whitespace-nowrap text-sm font-medium">
                                    @php
                                    $diff = ($physicalCounts[$product->id] ?? $product->quantity) - $product->quantity;
                                    @endphp
                                    <span class="{{ $diff > 0 ? 'text-green-600' : ($diff < 0 ? 'text-red-600' : '') }}">
                                        {{ $diff > 0 ? '+' : '' }}{{ $diff }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-800 dark:text-gray-100 whitespace-nowrap">
                                    <input type="text" wire:model="notes.{{ $product->id }}" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" placeholder="Opsional">
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-gray-800 dark:text-gray-100 text-center text-sm">Tidak ada produk ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $products->links() }}
                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Proses dan Simpan Penyesuaian
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>