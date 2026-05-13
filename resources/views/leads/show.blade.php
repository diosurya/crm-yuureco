<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Lead Details') }}: {{ $lead->name }}
            </h2>
            <a href="{{ route('leads.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-xs uppercase">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-bold border-b pb-2 mb-4">Informasi Kontak</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-gray-500 block text-sm">Nama</span>
                                <span class="font-semibold text-gray-900">{{ $lead->name }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-sm">Email</span>
                                <span class="font-semibold text-gray-900">{{ $lead->email }}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold border-b pb-2 mb-4">Status Prospek</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-gray-500 block text-sm">Status</span>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $lead->status == 'new' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $lead->status == 'contacted' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $lead->status == 'qualified' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $lead->status == 'lost' ? 'bg-red-100 text-red-800' : '' }}
                                ">
                                    {{ ucfirst($lead->status) }}
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-sm">Source (Sumber)</span>
                                <span class="font-semibold text-gray-900">{{ $lead->source ?: 'Unknown' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-sm">Terdaftar Pada</span>
                                <span class="font-semibold text-gray-900">{{ $lead->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex gap-3 border-t pt-6">
                    <a href="{{ route('leads.edit', $lead) }}" class="bg-amber-500 hover:bg-amber-700 text-white font-bold py-2 px-6 rounded text-sm uppercase flex items-center">
                        <i class="fa-solid fa-pen-to-square mr-2"></i> Edit Data
                    </a>
                    <form action="{{ route('leads.destroy', $lead) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-800 text-white font-bold py-2 px-6 rounded text-sm uppercase flex items-center" onclick="return confirm('Are you sure?')">
                            <i class="fa-solid fa-trash-can mr-2"></i> Hapus Lead
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
