<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Member') }}
        </h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">

            <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
                {{-- Form Pencarian --}}
                <form method="GET" action="{{ route('members.index') }}" class="w-full md:w-1/2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, kode, atau telepon member..." class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                </form>
                {{-- Tombol Tambah Member --}}
                <a href="{{ route('members.create') }}" class="w-full md:w-auto text-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Tambah Member Baru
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
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">{!! sortable_header('Nama', 'name', $sortBy, $sortDirection) !!}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">{!! sortable_header('Aktif Sampai', 'subscription_end_date', $sortBy, $sortDirection) !!}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($members as $member)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $member->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                {{ $member->subscription_end_date ? $member->subscription_end_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($member->subscription_end_date && $member->subscription_end_date->gte(now()->startOfDay()))
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('subscriptions.extend', $member->id) }}" class="text-blue-600 hover:text-blue-900">Perpanjang</a>
                                    <a href="{{ route('members.edit', $member->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <form id="delete-form-{{ $member->id }}" action="{{ route('members.destroy', $member->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $member->id }})" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center">Tidak ada data member yang cocok.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $members->withQueryString()->links() }}
            </div>
        </div>
    </div>
    @push('scripts')
    {{-- Script confirmDelete tidak berubah, sudah ada dari file Anda --}}
    <script>
        function confirmDelete(memberId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data member ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + memberId).submit();
                }
            })
        }
    </script>
    @endpush
</x-app-layout>