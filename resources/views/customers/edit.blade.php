<x-app-layout>
    @section('title', 'Edit Pelanggan: ' . $customer->name)

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('customers.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fa-solid fa-arrow-left text-xl"></i>
            </a>
            <h2 class="text-2xl font-bold text-gray-900">Edit Pelanggan</h2>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <form method="POST" action="{{ route('customers.update', $customer) }}" class="p-8 space-y-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Nama -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-bold text-gray-700 ml-1">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $customer->name) }}" required class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white transition-all sm:text-sm" placeholder="Masukkan nama pelanggan">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nomor WA -->
                    <div class="space-y-2">
                        <label for="whatsapp" class="block text-sm font-bold text-gray-700 ml-1">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $customer->whatsapp) }}" required class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white transition-all sm:text-sm" placeholder="Contoh: 08123456789">
                        @error('whatsapp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-bold text-gray-700 ml-1">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $customer->email) }}" required class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white transition-all sm:text-sm" placeholder="email@contoh.com">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Lokasi -->
                    <div class="space-y-2">
                        <label for="location" class="block text-sm font-bold text-gray-700 ml-1">Lokasi / Kota</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $customer->location) }}" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white transition-all sm:text-sm" placeholder="Contoh: Jakarta Selatan">
                        @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tanggal Pembelian -->
                    <div class="space-y-2">
                        <label for="purchase_date" class="block text-sm font-bold text-gray-700 ml-1">Tanggal Pembelian</label>
                        <input type="date" name="purchase_date" id="purchase_date" value="{{ old('purchase_date', $customer->purchase_date?->format('Y-m-d')) }}" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white transition-all sm:text-sm">
                        @error('purchase_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Pesanan -->
                    <div class="md:col-span-2 space-y-2">
                        <label for="order" class="block text-sm font-bold text-gray-700 ml-1">Pesanan / Produk</label>
                        <input type="text" name="order" id="order" value="{{ old('order', $customer->order) }}" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white transition-all sm:text-sm" placeholder="Contoh: Paket Bundling A, Jasa Desain">
                        @error('order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Chat Penting -->
                    <div class="md:col-span-2 space-y-2">
                        <label for="important_chat" class="block text-sm font-bold text-gray-700 ml-1">Chat Penting / Catatan</label>
                        <textarea name="important_chat" id="important_chat" rows="4" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white transition-all sm:text-sm" placeholder="Catatan penting dari percakapan...">{{ old('important_chat', $customer->important_chat) }}</textarea>
                        @error('important_chat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-100 flex flex-col sm:flex-row justify-end gap-3">
                    <a href="{{ route('customers.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-white border border-gray-300 rounded-xl font-bold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition-all">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center px-10 py-3 bg-brand border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-opacity-90 transition-all shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
