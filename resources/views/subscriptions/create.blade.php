<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Perpanjang / Daftar Membership untuk: ') . $member->name }}
        </h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
            <form method="POST" action="{{ route('subscriptions.store', $member->id) }}">
                @csrf
                <div class="mb-4">
                    <p>Pilih Paket Membership:</p>
                </div>

                <div class="space-y-4">
                    @foreach($membershipTypes as $type)
                    <label for="type_{{ $type->id }}" class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700">
                        <input type="radio" id="type_{{ $type->id }}" name="membership_type_id" value="{{ $type->id }}" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                        <div class="ml-3 text-sm">
                            <span class="font-medium text-gray-900 dark:text-gray-100">{{ $type->name }}</span>
                            <p class="text-gray-500 dark:text-gray-400">Durasi: {{ $type->duration_days }} hari - Biaya: Rp {{ number_format($type->price, 0, ',', '.') }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('membership_type_id')" class="mt-2" />

                <div class="flex items-center justify-end mt-6">
                    <a href="{{ route('members.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 disabled:opacity-25 transition ease-in-out duration-150 mr-3">
                        Batal
                    </a>
                    <x-primary-button>
                        {{ __('Proses Pembayaran') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>