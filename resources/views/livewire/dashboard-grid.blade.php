<div class="mt-8">
    <h3 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Pinned Widgets</h3>
    
    @if($widgets->isEmpty())
        <div class="text-center py-8 bg-gray-50 dark:bg-gray-800 rounded-lg border border-dashed border-gray-300 dark:border-gray-700">
            <p class="text-gray-500 dark:text-gray-400">No pinned widgets yet. Ask the AI to create a chart and then pin it!</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($widgets as $widget)
                <div class="relative bg-white dark:bg-gray-800 rounded-xl border border-neutral-200 dark:border-neutral-700 overflow-hidden shadow-sm hover:shadow-md transition-shadow p-4">
                    <div class="flex justify-between items-center mb-2">
                        <h4 class="font-semibold text-gray-700 dark:text-gray-200">{{ $widget->title }}</h4>
                        <button wire:click="deleteWidget({{ $widget->id }})" class="text-gray-400 hover:text-red-500 transition-colors">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <div class="aspect-video w-full relative" wire:ignore>
                        @if($widget->type == 'table')
                            <div class="overflow-auto h-full text-xs">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-gray-50 dark:bg-gray-700">
                                            @foreach(array_keys((array)($widget->config['data'][0] ?? [])) as $header)
                                                <th class="px-2 py-1 text-left">{{ ucfirst($header) }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($widget->config['data'] ?? [] as $row)
                                            <tr class="border-b dark:border-gray-700">
                                                @foreach((array)$row as $cell)
                                                    <td class="px-2 py-1">{{ $cell }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <canvas id="widget-chart-{{ $widget->id }}"></canvas>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    setTimeout(() => {
                                        const ctx = document.getElementById('widget-chart-{{ $widget->id }}').getContext('2d');
                                        new Chart(ctx, {
                                            type: '{{ $widget->type }}', // 'bar', 'line', 'doughnut', etc.
                                            data: {
                                                labels: @json($widget->config['labels'] ?? []),
                                                datasets: [{
                                                    label: '{{ $widget->title }}',
                                                    data: @json($widget->config['data'] ?? []),
                                                    backgroundColor: [
                                                        'rgba(59, 130, 246, 0.8)',
                                                        'rgba(16, 185, 129, 0.8)',
                                                        'rgba(139, 92, 246, 0.8)',
                                                        'rgba(245, 158, 11, 0.8)',
                                                        'rgba(239, 68, 68, 0.8)'
                                                    ],
                                                    borderColor: 'rgba(59, 130, 246, 1)',
                                                    borderWidth: 1
                                                }]
                                            },
                                            options: {
                                                responsive: true,
                                                maintainAspectRatio: false,
                                                plugins: {
                                                    legend: {
                                                        display: {{ $widget->type == 'doughnut' || $widget->type == 'pie' ? 'true' : 'false' }},
                                                        position: 'right'
                                                    }
                                                }
                                            }
                                        });
                                    }, 500); // Delay to ensure DOM is ready
                                });
                            </script>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
