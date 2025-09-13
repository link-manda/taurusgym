<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Produk: ') . $product->name }}
        </h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
            <form method="POST" action="{{ route('products.update', $product->id) }}">
                @csrf
                @method('PUT')

                <!-- Kode Produk -->
                <div class="mb-4">
                    <x-input-label for="sku" :value="__('Kode Produk')" />
                    <x-text-input id="sku" class="block mt-1 w-full" type="text" name="sku" :value="old('sku', $product->sku)" required autofocus />
                    <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                </div>

                <!-- Nama Produk -->
                <div class="mb-4">
                    <x-input-label for="name" :value="__('Nama Produk')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $product->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <x-input-label for="description" :value="__('Deskripsi (Opsional)')" />
                    <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Harga Beli / Modal -->
                    <div class="mb-4">
                        <x-input-label for="purchase_price" :value="__('Harga Beli (Modal)')" />
                        <x-text-input id="purchase_price" class="block mt-1 w-full" type="number" name="purchase_price" :value="old('purchase_price', $product->purchase_price)" required />
                        <x-input-error :messages="$errors->get('purchase_price')" class="mt-2" />
                    </div>

                    <!-- Harga Jual -->
                    <div class="mb-4">
                        <x-input-label for="selling_price" :value="__('Harga Jual')" />
                        <x-text-input id="selling_price" class="block mt-1 w-full" type="number" name="selling_price" :value="old('selling_price', $product->selling_price)" required />
                        <x-input-error :messages="$errors->get('selling_price')" class="mt-2" />
                    </div>

                    <!-- Stok -->
                    <div class="mb-4">
                        <x-input-label for="quantity" :value="__('Stok')" />
                        <x-text-input id="quantity" class="block mt-1 w-full" type="number" name="quantity" :value="old('quantity', $product->quantity)" required />
                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center justify-end mt-4">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 disabled:opacity-25 transition ease-in-out duration-150 mr-3">
                        Batal
                    </a>
                    <x-primary-button>
                        {{ __('Update Produk') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>