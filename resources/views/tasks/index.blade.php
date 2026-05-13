<x-app-layout>
    @section('title', 'Manajemen Tugas')

    <div class="space-y-6" x-data="{ 
        deleteOpen: false, 
        deleteUrl: '',
        confirmDelete(url) {
            this.deleteUrl = url;
            this.deleteOpen = true;
        }
    }">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900">Daftar Tugas</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('tasks.export') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-brand transition ease-in-out duration-150">
                    <i class="fa-solid fa-file-export mr-2 text-gray-400"></i> Export
                </a>
                <button type="button" @click="$dispatch('open-modal', 'import-modal')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-brand transition ease-in-out duration-150">
                    <i class="fa-solid fa-file-import mr-2 text-gray-400"></i> Import
                </button>
                <a href="{{ route('tasks.create') }}" class="inline-flex items-center px-4 py-2 bg-brand border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-opacity-90 transition ease-in-out duration-150 shadow-sm">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Tugas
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
                <form action="{{ route('tasks.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-48">
                        <select name="status" class="block w-full px-3 py-2.5 border border-gray-200 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white sm:text-sm transition-all text-gray-700">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div class="w-full md:w-48">
                        <select name="priority" class="block w-full px-3 py-2.5 border border-gray-200 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-brand/20 focus:border-brand focus:bg-white sm:text-sm transition-all text-gray-700">
                            <option value="">Semua Prioritas</option>
                            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center px-6 py-2.5 bg-gray-900 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-gray-800 transition-all shadow-sm">
                        Filter Tugas
                    </button>
                    @if(request('status') || request('priority'))
                        <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-100 border border-transparent rounded-xl font-bold text-xs text-gray-600 uppercase tracking-widest hover:bg-gray-200 transition-all">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-10">Check</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tugas</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Prioritas</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Deadline</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-50">
                        @forelse($tasks as $task)
                            <tr class="hover:bg-gray-50/80 transition-colors {{ $task->status === 'completed' ? 'opacity-60 bg-gray-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="focus:outline-none group">
                                            @if($task->status === 'completed')
                                                <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
                                            @else
                                                <i class="fa-regular fa-circle text-gray-300 text-xl group-hover:text-brand transition-colors"></i>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold {{ $task->status === 'completed' ? 'line-through text-gray-400' : 'text-gray-900' }}">
                                        {{ $task->title }}
                                    </div>
                                    @if($task->description)
                                        <div class="text-xs text-gray-400 line-clamp-1">{{ $task->description }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full 
                                        {{ $task->priority == 'high' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $task->priority == 'medium' ? 'bg-amber-100 text-amber-800' : '' }}
                                        {{ $task->priority == 'low' ? 'bg-blue-100 text-blue-800' : '' }}
                                    ">
                                        {{ strtoupper($task->priority) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                    <i class="fa-regular fa-calendar mr-2 text-gray-300"></i> {{ $task->due_date?->format('d/m/Y') ?: '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-1">
                                        <a href="{{ route('tasks.show', $task) }}" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('tasks.edit', $task) }}" class="p-2 text-brand hover:bg-orange-50 rounded-lg transition-colors">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button type="button" @click="confirmDelete('{{ route('tasks.destroy', $task) }}')" class="p-2 text-red-400 hover:bg-red-50 hover:text-red-600 rounded-lg transition-colors">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500 italic">Tidak ada tugas ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($tasks->hasPages())
                <div class="px-6 py-4 border-t border-gray-50">
                    {{ $tasks->links() }}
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
                                <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">Hapus Tugas</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus tugas ini?</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex flex-col sm:flex-row-reverse gap-3">
                            <form :action="deleteUrl" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:text-sm transition-all uppercase tracking-widest">
                                    Hapus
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
        <form method="post" action="{{ route('tasks.import') }}" enctype="multipart/form-data" class="p-8">
            @csrf
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-brand/10 rounded-full mb-4">
                    <i class="fa-solid fa-file-import text-3xl text-brand"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-900">Import Data Tugas</h2>
                <p class="mt-1 text-sm text-gray-500 italic">Unggah file Excel (.xlsx atau .csv) untuk memproses data massal.</p>
            </div>
            
            <div class="space-y-4">
                <div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-brand/50 transition-colors bg-gray-50/50">
                    <input type="file" name="file" id="import-file-tasks" class="hidden" required onchange="document.getElementById('file-name-tasks').textContent = this.files[0].name">
                    <label for="import-file-tasks" class="cursor-pointer group">
                        <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-300 group-hover:text-brand transition-colors mb-3"></i>
                        <p class="text-sm font-bold text-gray-600" id="file-name-tasks">Pilih file atau tarik ke sini</p>
                        <p class="text-xs text-gray-400 mt-1">Maksimal 10MB (XLSX, CSV)</p>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 bg-orange-50 rounded-xl border border-orange-100">
                    <div class="flex items-center text-orange-800 text-sm font-medium">
                        <i class="fa-solid fa-circle-info mr-2"></i> Gunakan template kami
                    </div>
                    <a href="{{ route('tasks.template') }}" class="text-sm font-bold text-brand hover:underline">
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
