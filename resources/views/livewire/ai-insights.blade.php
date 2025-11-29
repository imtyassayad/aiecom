<?php

use function Livewire\Volt\{state, layout, mount, on};

layout('components.layouts.app', ['title' => 'AI Insights']);

state(['visualization' => null]);

mount(function () {
    $this->visualization = session('ai_visualization');
});

on(['insight-generated' => function ($data) {
    $this->visualization = $data;
    $this->dispatch('chart-updated');
}]);

?>

<div class="ai-insights-page">
    <!-- Header Section -->
    <div class="insights-header">
        <div>
            <h1 class="page-title">
                <i class="fas fa-brain"></i> AI Generated Insights
            </h1>
            <p class="page-subtitle">Visualized data based on your request</p>
        </div>
        <a href="{{ route('home') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    @if($visualization)
        <div class="visualization-card">
            <!-- Background Glow Effect -->
            <div class="card-glow"></div>
            
            <h2 class="card-title">
                {{ ucfirst($visualization['data']['type'] ?? 'Report') }} Analysis
            </h2>

            <div class="visualization-content">
                @if(($visualization['type'] ?? '') === 'table')
                    <!-- Table View -->
                    <div class="table-wrapper">
                        <table class="styled-table">
                            <thead>
                                <tr>
                                    @foreach(array_keys((array)($visualization['data'][0] ?? [])) as $header)
                                        <th>
                                            {{ ucfirst(str_replace('_', ' ', $header)) }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($visualization['data'] ?? [] as $row)
                                    <tr>
                                        @foreach((array)$row as $cell)
                                            <td>
                                                {{ $cell }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <!-- Chart View -->
                    <div class="chart-wrapper" id="chart-container" data-chart="{{ json_encode($visualization['data'] ?? []) }}">
                        <canvas id="aiInsightChart"></canvas>
                    </div>

                    @if(isset($visualization['table_data']))
                        <div class="detailed-data-section">
                            <h3 class="section-title">Detailed Data</h3>
                            <div class="table-wrapper">
                                <table class="styled-table">
                                    <thead>
                                        <tr>
                                            @foreach(array_keys((array)($visualization['table_data'][0] ?? [])) as $header)
                                                <th>
                                                    {{ ucfirst(str_replace('_', ' ', $header)) }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($visualization['table_data'] ?? [] as $row)
                                            <tr>
                                                @foreach((array)$row as $cell)
                                                    <td>
                                                        {{ $cell }}
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Chart Script -->
                    <script>
                        // Function to init chart
                        const initAiChart = () => {
                            const ctx = document.getElementById('aiInsightChart');
                            const container = document.getElementById('chart-container');
                            
                            if (ctx && container) {
                                // Destroy existing chart if it exists to prevent duplicates/errors
                                const existingChart = Chart.getChart(ctx);
                                if (existingChart) {
                                    existingChart.destroy();
                                }

                                let chartData = [];
                                try {
                                    chartData = JSON.parse(container.getAttribute('data-chart'));
                                } catch(e) {
                                    console.error('Error parsing chart data', e);
                                    return;
                                }
                                
                                // Prepare datasets with styling based on variant/type
                                const datasets = (chartData.datasets || []).map(ds => {
                                    const variant = chartData.variant;
                                    const type = chartData.type;
                                    
                                    let style = {
                                        borderWidth: 2,
                                        tension: 0.4,
                                        fill: true
                                    };

                                    if (variant === 'spike') {
                                        style.tension = 0;
                                        style.fill = 'origin';
                                        style.pointRadius = 0;
                                        style.borderWidth = 2;
                                    } else if (variant === 'area') {
                                        style.fill = 'origin';
                                        style.tension = 0.4;
                                    } else if (type === 'bar') {
                                        style.borderRadius = 8;
                                        style.borderSkipped = false;
                                    }

                                    // Apply gradient colors
                                    if (!ds.backgroundColor) {
                                        if (type === 'doughnut' || type === 'pie') {
                                            ds.backgroundColor = [
                                                '#6366f1',
                                                '#10b981',
                                                '#8b5cf6',
                                                '#f59e0b',
                                                '#ef4444'
                                            ];
                                            ds.borderColor = 'rgba(255, 255, 255, 0.1)';
                                            ds.borderWidth = 2;
                                        } else {
                                            ds.backgroundColor = 'rgba(99, 102, 241, 0.2)';
                                            ds.borderColor = '#6366f1';
                                        }
                                    }

                                    return { ...ds, ...style };
                                });

                                new Chart(ctx.getContext('2d'), {
                                    type: chartData.type || 'line',
                                    data: {
                                        labels: chartData.labels || [],
                                        datasets: datasets
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: {
                                            legend: {
                                                display: true,
                                                position: 'top',
                                                labels: { 
                                                    color: '#a0aec0',
                                                    font: {
                                                        size: 12,
                                                        weight: '600'
                                                    },
                                                    padding: 15
                                                }
                                            },
                                            tooltip: {
                                                backgroundColor: 'rgba(20, 25, 50, 0.95)',
                                                titleColor: '#fff',
                                                bodyColor: '#e5e7eb',
                                                borderColor: 'rgba(99, 102, 241, 0.5)',
                                                borderWidth: 1,
                                                padding: 12,
                                                cornerRadius: 8,
                                                displayColors: true
                                            }
                                        },
                                        scales: {
                                            y: {
                                                display: chartData.type !== 'doughnut' && chartData.type !== 'pie',
                                                beginAtZero: true,
                                                grid: { 
                                                    color: 'rgba(255, 255, 255, 0.05)',
                                                    drawBorder: false
                                                },
                                                ticks: { 
                                                    color: '#a0aec0',
                                                    font: { size: 11 }
                                                }
                                            },
                                            x: {
                                                display: chartData.type !== 'doughnut' && chartData.type !== 'pie',
                                                grid: { display: false },
                                                ticks: { 
                                                    color: '#a0aec0',
                                                    font: { size: 11 }
                                                }
                                            }
                                        }
                                    }
                                });
                            }
                        };

                        // Run on initial load
                        document.addEventListener('DOMContentLoaded', initAiChart);
                        // Run on Livewire navigation
                        document.addEventListener('livewire:navigated', initAiChart);
                        // Run when chart is updated via Livewire event
                        document.addEventListener('chart-updated', () => {
                            setTimeout(initAiChart, 50);
                        });
                    </script>
                @endif
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-magic"></i>
            </div>
            <h3 class="empty-title">No Insights Generated Yet</h3>
            <p class="empty-text">
                Ask the AI assistant to "Show revenue chart" or "Analyze top products" to generate visualizations here.
            </p>
        </div>
    @endif
    
    <style>
    /* AI Insights Page Styles */
    .ai-insights-page {
        padding: var(--spacing-xl);
        max-width: 100%;
    }

    /* Header */
    .insights-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: var(--spacing-xl);
    }

    .page-title {
        font-size: var(--font-size-3xl);
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: var(--spacing-sm);
        display: flex;
        align-items: center;
        gap: var(--spacing-md);
    }

    .page-title i {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .page-subtitle {
        font-size: var(--font-size-base);
        color: var(--text-secondary);
    }

    .back-btn {
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
        padding: 12px 24px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-md);
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        font-size: var(--font-size-sm);
        transition: var(--transition-base);
    }

    .back-btn:hover {
        background: rgba(255, 255, 255, 0.08);
        border-color: var(--accent-primary);
        color: var(--text-primary);
        transform: translateX(-4px);
    }

    /* Visualization Card */
    .visualization-card {
        position: relative;
        background: var(--bg-card);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-lg);
        padding: var(--spacing-2xl);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .card-glow {
        position: absolute;
        top: -100px;
        right: -100px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
        pointer-events: none;
    }

    .card-title {
        font-size: var(--font-size-xl);
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: var(--spacing-xl);
        padding-bottom: var(--spacing-lg);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .visualization-content {
        min-height: 400px;
    }

    /* Chart Wrapper */
    .chart-wrapper {
        position: relative;
        height: 400px;
        width: 100%;
        margin-bottom: var(--spacing-xl);
        padding: var(--spacing-lg);
        background: rgba(0, 0, 0, 0.2);
        border-radius: var(--radius-md);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    /* Table Styles */
    .table-wrapper {
        overflow-x: auto;
        border-radius: var(--radius-md);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .styled-table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
    }

    .styled-table thead {
        background: rgba(255, 255, 255, 0.05);
    }

    .styled-table thead tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .styled-table th {
        padding: var(--spacing-md) var(--spacing-lg);
        text-align: left;
        font-size: var(--font-size-xs);
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .styled-table td {
        padding: var(--spacing-md) var(--spacing-lg);
        font-size: var(--font-size-sm);
        color: var(--text-secondary);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .styled-table tbody tr {
        transition: var(--transition-fast);
    }

    .styled-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.03);
    }

    /* Detailed Data Section */
    .detailed-data-section {
        margin-top: var(--spacing-2xl);
        padding-top: var(--spacing-xl);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .section-title {
        font-size: var(--font-size-lg);
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: var(--spacing-lg);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 120px 40px;
        background: var(--bg-card);
        backdrop-filter: blur(20px);
        border: 2px dashed rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-lg);
    }

    .empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        border-radius: var(--radius-full);
        background: rgba(99, 102, 241, 0.1);
        margin-bottom: var(--spacing-lg);
    }

    .empty-icon i {
        font-size: 2rem;
        color: var(--accent-primary);
    }

    .empty-title {
        font-size: var(--font-size-xl);
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: var(--spacing-md);
    }

    .empty-text {
        font-size: var(--font-size-base);
        color: var(--text-secondary);
        max-width: 500px;
        margin: 0 auto;
        line-height: 1.6;
    }
    </style>
</div>
