<x-app-layout>
    @section('title', 'Dashboard Overview')

    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Customers Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
                <div class="bg-blue-50 p-4 rounded-lg mr-4 text-blue-600">
                    <i class="fa-solid fa-users text-2xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Customers</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['customers'] }}</p>
                </div>
            </div>

            <!-- Leads Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
                <div class="bg-green-50 p-4 rounded-lg mr-4 text-green-600">
                    <i class="fa-solid fa-bullseye text-2xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Active Leads</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['leads'] }}</p>
                </div>
            </div>

            <!-- Tasks Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
                <div class="bg-orange-50 p-4 rounded-lg mr-4 text-orange-600">
                    <i class="fa-solid fa-list-check text-2xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Pending Tasks</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['tasks'] }}</p>
                </div>
            </div>
        </div>

        <!-- Chart Row -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Customer Growth (Last 6 Months)</h3>
            <div class="h-64">
                <canvas id="growthChart"></canvas>
            </div>
        </div>

        <!-- Tables Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Customers -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Pelanggan Terbaru</h3>
                    <a href="{{ route('customers.index') }}" class="text-sm font-medium text-brand hover:underline">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">WA</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentCustomers as $customer)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $customer->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $customer->whatsapp }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $customer->purchase_date?->format('d/m/Y') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada pelanggan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pending Tasks -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Task Pending</h3>
                    <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-brand hover:underline">Lihat Semua</a>
                </div>
                <div class="p-4 space-y-4">
                    @forelse($pendingTasks as $task)
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                            <div class="flex-shrink-0 pt-0.5">
                                <i class="fa-solid fa-circle-exclamation text-orange-400 mt-1"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $task->title }}</p>
                                <p class="text-xs text-gray-500">Due: {{ $task->due_date?->format('d M Y') ?? 'No date' }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-sm text-gray-500">Tidak ada task pending.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('growthChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartData['labels']) !!},
                    datasets: [{
                        label: 'New Customers',
                        data: {!! json_encode($chartData['data']) !!},
                        borderColor: '#6e4700',
                        backgroundColor: 'rgba(110, 71, 0, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
