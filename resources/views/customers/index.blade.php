<x-app-layout>
    @section('title', 'Data Pelanggan')

    <div class="space-y-6" x-data="{ 
        deleteOpen: false, 
        deleteUrl: '',
        confirmDelete(url) {
            this.deleteUrl = url;
            this.deleteOpen = true;
        }
    }">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900">Daftar Pelanggan</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('customers.export') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-brand transition ease-in-out duration-150">
                    <i class="fa-solid fa-file-export mr-2 text-gray-400"></i> Export
                </a>
                <button type="button" @click="$dispatch('open-modal', 'import-modal')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-brand transition ease-in-out duration-150">
                    <i class="fa-solid fa-file-import mr-2 text-gray-400"></i> Import
                </button>
                <a href="{{ route('customers.create') }}" class="inline-flex items-center px-4 py-2 bg-brand border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-opacity-90 active:bg-opacity-100 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Pelanggan
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-md shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fa-solid fa-circle-check text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-white">
                <form action="{{ route('customers.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="relative flex-1 group">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-brand transition-colors">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau nomor WA..." class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white sm:text-sm transition-all">
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center px-6 py-2.5 bg-gray-900 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-900 transition-all shadow-sm">
                        Cari Data
                    </button>
                    @if(request('search'))
                        <a href="{{ route('customers.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-100 border border-transparent rounded-xl font-bold text-xs text-gray-600 uppercase tracking-widest hover:bg-gray-200 transition-all">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Informasi Pelanggan</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kontak</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Lokasi</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tgl Beli</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-50">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-gray-900">{{ $customer->name }}</div>
                                    <div class="text-xs text-gray-500 mt-1 italic line-clamp-1">{{ $customer->order ?: 'Tidak ada detail pesanan' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="space-y-1">
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->whatsapp) }}" target="_blank" class="text-sm text-brand font-medium hover:underline flex items-center group">
                                            <i class="fa-brands fa-whatsapp mr-2 text-green-500 group-hover:scale-110 transition-transform"></i> {{ $customer->whatsapp }}
                                        </a>
                                        <div class="text-xs text-gray-400 flex items-center">
                                            <i class="fa-regular fa-envelope mr-2"></i> {{ $customer->email }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <i class="fa-solid fa-location-dot mr-1.5 text-gray-300"></i> {{ $customer->location ?: '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $customer->purchase_date?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end items-center gap-1">
                                        <a href="{{ route('customers.show', $customer) }}" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('customers.edit', $customer) }}" class="p-2 text-brand hover:bg-orange-50 rounded-lg transition-colors" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button type="button" @click="confirmDelete('{{ route('customers.destroy', $customer) }}')" class="p-2 text-red-400 hover:bg-red-50 hover:text-red-600 rounded-lg transition-colors" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <div class="bg-gray-50 p-4 rounded-full mb-4">
                                            <i class="fa-solid fa-users-slash text-4xl text-gray-200"></i>
                                        </div>
                                        <p class="text-lg font-bold text-gray-800">Data Tidak Ditemukan</p>
                                        <p class="text-sm text-gray-400 max-w-xs mx-auto">Coba gunakan kata kunci lain atau tambahkan pelanggan baru.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($customers->hasPages())
                <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/30">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>

        <!-- Delete Confirmation Modal -->
        <template x-if="deleteOpen">
            <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="deleteOpen = false" aria-hidden="true"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-6">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">Hapus Data Pelanggan</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex flex-col sm:flex-row-reverse gap-3">
                            <form :action="deleteUrl" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:text-sm transition-all uppercase tracking-widest">
                                    Ya, Hapus
                                </button>
                            </form>
                            <button type="button" @click="deleteOpen = false" class="w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand sm:text-sm transition-all uppercase tracking-widest">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Import Modal -->
    <x-modal name="import-modal" focusable>
        <form method="post" action="{{ route('customers.import') }}" enctype="multipart/form-data" class="p-8">
            @csrf
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-brand/10 rounded-full mb-4">
                    <i class="fa-solid fa-file-import text-3xl text-brand"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-900">Import Data Pelanggan</h2>
                <p class="mt-1 text-sm text-gray-500 italic">Unggah file Excel (.xlsx atau .csv) untuk memproses data massal.</p>
            </div>
            
            <div class="space-y-4">
                <div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-brand/50 transition-colors bg-gray-50/50">
                    <input type="file" name="file" id="import-file" class="hidden" required onchange="document.getElementById('file-name').textContent = this.files[0].name">
                    <label for="import-file" class="cursor-pointer group">
                        <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-300 group-hover:text-brand transition-colors mb-3"></i>
                        <p class="text-sm font-bold text-gray-600" id="file-name">Pilih file atau tarik ke sini</p>
                        <p class="text-xs text-gray-400 mt-1">Maksimal 10MB (XLSX, CSV)</p>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 bg-orange-50 rounded-xl border border-orange-100">
                    <div class="flex items-center text-orange-800 text-sm font-medium">
                        <i class="fa-solid fa-circle-info mr-2"></i> Gunakan template kami
                    </div>
                    <a href="{{ route('customers.template') }}" class="text-sm font-bold text-brand hover:underline">
                        Download Template
                    </a>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <button type="button" @click="$dispatch('close')" class="flex-1 px-4 py-3 bg-white border border-gray-300 rounded-xl font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition-all">
                    Batal
                </button>
                <button type="submit" class="flex-1 px-4 py-3 bg-brand border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-opacity-90 transition-all shadow-sm">
                    Mulai Import
                </button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
