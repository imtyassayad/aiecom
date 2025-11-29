<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 gap-4 overflow-hidden">
        <!-- Left Content (Scrollable) -->
        <div class="flex-1 flex flex-col gap-6 overflow-y-auto pr-2">
            
            <!-- AI Preview Zone (Active Workspace) -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-eye text-indigo-500"></i> AI Preview Zone
                    </h2>
                    <span class="text-xs text-gray-500 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">Live Updates</span>
                </div>

                <!-- Dynamic Content Container -->
                <div id="preview-container" class="min-h-[300px]">
                    <!-- Charts Grid -->
                    <div id="charts-preview" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-gray-50 dark:bg-gray-900">
                            <canvas id="revenueChart" class="w-full h-full"></canvas>
                        </div>
                        <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-gray-50 dark:bg-gray-900">
                            <canvas id="categoryChart" class="w-full h-full"></canvas>
                        </div>
                        <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-gray-50 dark:bg-gray-900">
                            <canvas id="conversionChart" class="w-full h-full"></canvas>
                        </div>
                    </div>

                    <!-- Table Preview (Hidden by default) -->
                    <div id="table-preview" class="hidden mt-4 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-gray-900">
                        <div class="overflow-x-auto">
                            <table id="ordersTable" class="min-w-full text-sm">
                                <thead class="bg-gray-50 dark:bg-gray-800">
                                    <tr class="border-b dark:border-gray-700">
                                        <!-- Dynamic Headers -->
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <!-- Dynamic Data -->
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-800 border-t dark:border-gray-700">
                            <span id="pageInfo" class="text-xs text-gray-500">Page <span id="currentPage">1</span></span>
                            <div class="flex gap-2">
                                <button id="prevPage" class="px-2 py-1 text-xs rounded border border-gray-300 hover:bg-gray-100">Prev</button>
                                <button id="nextPage" class="px-2 py-1 text-xs rounded border border-gray-300 hover:bg-gray-100">Next</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pinned Widgets Grid -->
            <livewire:dashboard-grid />
            
        </div>

        <!-- Right Sidebar (Chat) -->
        <div class="w-96 h-full shrink-0">
            <div class="h-full rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-gray-800 overflow-hidden shadow-lg">
                <livewire:components.chat />
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Initialize dashboard components
        let revenueChart, categoryChart, conversionChart;
        let currentOrdersData = [];
        let currentPage = 1;
        const itemsPerPage = 5;

        // Initialize charts and table
        function initDashboard() {
            initCharts();
            // Load initial data if needed, or wait for AI
        }

        function initCharts() {
            // Revenue Chart (Default)
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            revenueChart = new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Revenue',
                        data: [0, 0, 0, 0, 0, 0],
                        borderColor: 'rgb(79, 70, 229)',
                        backgroundColor: 'rgba(79, 70, 229, 0.05)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });

            // Category Chart (Default)
            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            categoryChart = new Chart(categoryCtx, {
                type: 'bar',
                data: {
                    labels: ['A', 'B', 'C', 'D'],
                    datasets: [{
                        label: 'Sales',
                        data: [0, 0, 0, 0],
                        backgroundColor: ['#3b82f6', '#10b981', '#8b5cf6', '#f59e0b']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });

            // Conversion Chart (Default)
            const conversionCtx = document.getElementById('conversionChart').getContext('2d');
            conversionChart = new Chart(conversionCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Direct', 'Social', 'Email'],
                    datasets: [{
                        data: [0, 0, 0],
                        backgroundColor: ['#6366f1', '#10b981', '#f59e0b']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } }
            });
        }

        function renderOrdersTable() {
            const tbody = document.getElementById('tableBody');
            const theadRow = document.querySelector('#ordersTable thead tr');
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const pageData = currentOrdersData.slice(startIndex, endIndex);

            tbody.innerHTML = '';
            theadRow.innerHTML = '';

            if (currentOrdersData.length > 0) {
                const sampleRow = currentOrdersData[0];
                const headers = Object.keys(sampleRow);
                
                // Create Headers
                headers.forEach(header => {
                    const th = document.createElement('th');
                    th.className = "py-2 px-4 text-left font-medium text-gray-500 uppercase tracking-wider";
                    th.textContent = header.replace(/_/g, ' ');
                    theadRow.appendChild(th);
                });

                // Create Rows
                pageData.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.className = "border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors";
                    headers.forEach(header => {
                        const td = document.createElement('td');
                        td.className = "py-2 px-4 text-gray-700 dark:text-gray-300";
                        td.textContent = row[header];
                        tr.appendChild(td);
                    });
                    tbody.appendChild(tr);
                });
            }

            // Update pagination info
            const totalPages = Math.ceil(currentOrdersData.length / itemsPerPage);
            document.getElementById('currentPage').textContent = currentPage;
            
            // Enable/disable pagination buttons
            document.getElementById('prevPage').disabled = currentPage === 1;
            document.getElementById('nextPage').disabled = currentPage === totalPages || totalPages === 0;
        }

        // Pagination controls
        document.getElementById('prevPage').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderOrdersTable();
            }
        });

        document.getElementById('nextPage').addEventListener('click', () => {
            const totalPages = Math.ceil(currentOrdersData.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderOrdersTable();
            }
        });

        // Enhanced chart update function
        window.updateDashboardCharts = function(chartData) {
            if (!chartData || !chartData.type) return;

            // Show charts, hide table
            document.getElementById('charts-preview').classList.remove('hidden');
            document.getElementById('table-preview').classList.add('hidden');

            // Determine which chart to update based on the data or the context
            let chartToUpdate = null;
            let chartContext = null;

            // Simple heuristic: 
            // If labels look like months -> Revenue Chart (Line)
            // If labels look like categories/products -> Category Chart (Bar)
            // Otherwise -> Conversion Chart (Doughnut)
            
            const labels = chartData.labels.map(l => String(l).toLowerCase());
            
            if (labels.some(l => ['jan', 'feb', 'mar', 'january', 'february'].includes(l))) {
                chartToUpdate = revenueChart;
                chartContext = 'revenue';
            } else if (chartData.type === 'doughnut' || chartData.type === 'pie') {
                chartToUpdate = conversionChart;
                chartContext = 'conversion';
            } else {
                chartToUpdate = categoryChart;
                chartContext = 'category';
            }

            if (chartToUpdate) {
                // Update chart data
                chartToUpdate.data.labels = chartData.labels;
                
                if (chartToUpdate.data.datasets.length > 0) {
                    chartToUpdate.data.datasets[0].data = chartData.data;
                    chartToUpdate.data.datasets[0].label = chartData.label || 'Data';
                    
                    // Update colors if needed
                    if (chartData.type === 'bar' || chartData.type === 'doughnut' || chartData.type === 'pie') {
                         chartToUpdate.data.datasets[0].backgroundColor = getColors(chartData.data.length);
                    }
                }

                // Update chart type if needed
                if (chartToUpdate.config.type !== chartData.type) {
                    chartToUpdate.destroy();
                    const ctxId = chartContext === 'revenue' ? 'revenueChart' : (chartContext === 'category' ? 'categoryChart' : 'conversionChart');
                    const newCtx = document.getElementById(ctxId).getContext('2d');
                    
                    const newChart = new Chart(newCtx, {
                        type: chartData.type,
                        data: chartToUpdate.data,
                        options: chartToUpdate.options
                    });
                    
                    if (chartContext === 'revenue') revenueChart = newChart;
                    else if (chartContext === 'category') categoryChart = newChart;
                    else conversionChart = newChart;
                } else {
                    chartToUpdate.update();
                }
            }
        };

        window.updateDashboardTable = function(tableData) {
            if (!tableData) return;

            // Show table, hide charts
            document.getElementById('charts-preview').classList.add('hidden');
            document.getElementById('table-preview').classList.remove('hidden');

            currentOrdersData = tableData;
            currentPage = 1;
            renderOrdersTable();
        };

        function getColors(count) {
            const colors = [
                'rgba(59, 130, 246, 0.8)', 'rgba(16, 185, 129, 0.8)', 'rgba(139, 92, 246, 0.8)',
                'rgba(245, 158, 11, 0.8)', 'rgba(239, 68, 68, 0.8)', 'rgba(236, 72, 153, 0.8)'
            ];
            return Array.from({length: count}, (_, i) => colors[i % colors.length]);
        }

        document.addEventListener('DOMContentLoaded', initDashboard);
    </script>
</x-layouts.app>