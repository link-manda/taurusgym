<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Produk') }}
        </h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">

            <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
                {{-- Form Pencarian --}}
                <form method="GET" action="{{ route('products.index') }}" class="w-full md:w-1/2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau kode produk..." class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                </form>
                {{-- Tombol Tambah Produk --}}
                <a href="{{ route('products.create') }}" class="w-full md:w-auto text-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Tambah Produk Baru
                </a>
            </div>

            @if(session('success'))
            <div class="mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                {{ session('success') }}
            </div>
            @endif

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
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">{!! sortable_header('Kode', 'sku', $sortBy, $sortDirection) !!}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">{!! sortable_header('Nama Produk', 'name', $sortBy, $sortDirection) !!}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">{!! sortable_header('Harga Jual', 'selling_price', $sortBy, $sortDirection) !!}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">{!! sortable_header('Stok', 'quantity', $sortBy, $sortDirection) !!}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($products as $product)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $product->sku }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $product->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $product->quantity }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('products.edit', $product->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <form id="delete-form-{{ $product->id }}" action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $product->id }})" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center">Belum ada data produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        function confirmDelete(productId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data produk ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + productId).submit();
                }
            })
        }
    </script>
    @endpush
</x-app-layout>