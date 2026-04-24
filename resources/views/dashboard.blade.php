<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('CRM Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- KPIs -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 font-medium">Pipeline Value</div>
                    <div class="text-3xl font-bold text-gray-900">${{ number_format($pipelineValue) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 font-medium">Revenue Won</div>
                    <div class="text-3xl font-bold text-green-600">${{ number_format($wonValue) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 font-medium">Active Deals</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $activeDealsCount }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 font-medium">Pending Tasks</div>
                    <div class="text-3xl font-bold text-red-600">{{ $tasksCount }}</div>
                </div>
            </div>

            <!-- Charts & Upcoming Tasks -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Chart -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Deals by Stage</h3>
                    <canvas id="dealsChart"></canvas>
                </div>

                <!-- Upcoming Tasks -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Upcoming Tasks</h3>
                    <div class="space-y-4">
                        @forelse($upcomingTasks as $task)
                            <div class="flex items-center justify-between border-b pb-2">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $task->title }}</div>
                                    <div class="text-sm text-gray-500">Due: {{ $task->due_date?->format('M d, Y') ?? 'No date' }}</div>
                                </div>
                                <div class="text-sm">
                                    @if($task->taskable)
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                            {{ class_basename($task->taskable_type) }}: {{ $task->taskable->name ?? $task->taskable->full_name ?? 'Item' }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-gray-500">No upcoming tasks! 🎉</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('dealsChart').getContext('2d');
            const data = @json($dealsByStage);
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        data: Object.values(data),
                        backgroundColor: [
                            '#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444', '#ef4444'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        });
    </script>
</x-app-layout>
