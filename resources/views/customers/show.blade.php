<x-app-layout>
    @section('title', 'Detail Pelanggan: ' . $customer->name)

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('customers.index') }}" class="text-gray-500 hover:text-gray-700">
                    <i class="fa-solid fa-arrow-left text-xl"></i>
                </a>
                <h2 class="text-2xl font-bold text-gray-900">Detail Pelanggan</h2>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('customers.edit', $customer) }}" class="inline-flex items-center px-4 py-2 bg-brand border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                    <i class="fa-solid fa-pen-to-square mr-2"></i> Edit
                </a>
                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-white border border-red-300 rounded-lg font-semibold text-xs text-red-600 uppercase tracking-widest shadow-sm hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fa-solid fa-trash mr-2"></i> Hapus
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">Informasi Dasar</h3>
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                                <dd class="mt-1 text-sm font-bold text-gray-900">{{ $customer->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $customer->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">WhatsApp</dt>
                                <dd class="mt-1 text-sm">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->whatsapp) }}" target="_blank" class="text-brand hover:underline flex items-center">
                                        <i class="fa-brands fa-whatsapp mr-2 text-green-500"></i> {{ $customer->whatsapp }}
                                    </a>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Lokasi</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $customer->location ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">Pesanan & Chat Penting</h3>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Pesanan Terakhir</dt>
                                <dd class="mt-1 p-3 bg-gray-50 rounded-lg text-sm text-gray-900 border border-gray-100 italic">
                                    {{ $customer->order ?? 'Belum ada pesanan recorded.' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Chat Penting / Catatan</dt>
                                <dd class="mt-1 p-4 bg-orange-50 rounded-lg text-sm text-gray-800 border border-orange-100 whitespace-pre-line">
                                    {{ $customer->important_chat ?? 'Tidak ada catatan penting.' }}
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Metadata</h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-gray-500">Tanggal Pembelian</p>
                                <p class="text-sm font-medium text-gray-900">{{ $customer->purchase_date?->format('d F Y') ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Ditambahkan Pada</p>
                                <p class="text-sm font-medium text-gray-900">{{ $customer->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Update Terakhir</p>
                                <p class="text-sm font-medium text-gray-900">{{ $customer->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-brand rounded-xl shadow-sm p-6 text-white">
                    <h3 class="text-lg font-bold mb-2">Butuh Bantuan?</h3>
                    <p class="text-xs text-white text-opacity-80 mb-4">Gunakan fitur chat WhatsApp untuk menghubungi pelanggan secara langsung dengan satu klik.</p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->whatsapp) }}" target="_blank" class="block w-full text-center py-2 bg-white text-brand rounded-lg font-bold text-sm hover:bg-opacity-90 transition-colors">
                        Hubungi via WA
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
