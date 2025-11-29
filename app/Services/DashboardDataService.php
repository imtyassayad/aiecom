<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardDataService
{
    /**
     * Parse time frame and return start/end dates with format
     */
    private function parseTimeFrame($timeFrame)
    {
        $data = [
            'currentStart' => now()->subMonths(6),
            'currentEnd' => now(),
            'prevStart' => now()->subMonths(12),
            'prevEnd' => now()->subMonths(6),
            'format' => 'M Y',
            'dbFormat' => '%Y-%m'
        ];

        switch (strtolower($timeFrame)) {
            case 'last month':
                $data['currentStart'] = now()->subMonth()->startOfMonth();
                $data['currentEnd'] = now()->subMonth()->endOfMonth();
                $data['prevStart'] = now()->subMonths(2)->startOfMonth();
                $data['prevEnd'] = now()->subMonths(2)->endOfMonth();
                $data['format'] = 'd M';
                $data['dbFormat'] = '%Y-%m-%d';
                break;
                
            case 'this month':
                $data['currentStart'] = now()->startOfMonth();
                $data['currentEnd'] = now();
                $data['prevStart'] = now()->subMonth()->startOfMonth();
                $data['prevEnd'] = now()->subMonth();
                $data['format'] = 'd M';
                $data['dbFormat'] = '%Y-%m-%d';
                break;
                
            case '1m':
            case '30d':
                $data['currentStart'] = now()->subDays(30);
                $data['currentEnd'] = now();
                $data['prevStart'] = now()->subDays(60);
                $data['prevEnd'] = now()->subDays(30);
                $data['format'] = 'd M';
                $data['dbFormat'] = '%Y-%m-%d';
                break;
                
            case '3m':
                $data['currentStart'] = now()->subMonths(3);
                $data['currentEnd'] = now();
                $data['prevStart'] = now()->subMonths(6);
                $data['prevEnd'] = now()->subMonths(3);
                $data['format'] = 'M Y';
                $data['dbFormat'] = '%Y-%m';
                break;
                
            case '1y':
            case 'year':
                $data['currentStart'] = now()->subYear();
                $data['currentEnd'] = now();
                $data['prevStart'] = now()->subYears(2);
                $data['prevEnd'] = now()->subYear();
                $data['format'] = 'M Y';
                $data['dbFormat'] = '%Y-%m';
                break;
        }

        return $data;
    }

    /**
     * Get revenue data using optimized Eloquent queries
     */
    public function getRevenueData($timeFrame = '6m')
    {
        $timeData = $this->parseTimeFrame($timeFrame);

        // Current period data using database aggregation
        $currentPeriod = Order::whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']])
            ->select(
                DB::raw("DATE_FORMAT(order_date, '{$timeData['dbFormat']}') as period"),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        // Previous period data
        $previousPeriod = Order::whereBetween('order_date', [$timeData['prevStart'], $timeData['prevEnd']])
            ->select(
                DB::raw("DATE_FORMAT(order_date, '{$timeData['dbFormat']}') as period"),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        // Format current data
        $currentData = [];
        foreach ($currentPeriod as $item) {
            $date = Carbon::parse($item->period);
            $label = $date->format($timeData['format']);
            $currentData[$label] = (float) $item->revenue;
        }

        // Format previous data
        $previousData = array_values($previousPeriod->pluck('revenue')->toArray());
        
        // Align data lengths
        $this->alignDataArrays($currentData, $previousData);

        return [
            'type' => 'line',
            'labels' => array_keys($currentData),
            'datasets' => [
                [
                    'label' => 'Current Period',
                    'data' => array_values($currentData),
                    'borderColor' => '#6366f1',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.1)',
                    'fill' => true,
                    'tension' => 0.4
                ],
                [
                    'label' => 'Previous Period',
                    'data' => $previousData,
                    'borderColor' => '#9ca3af',
                    'backgroundColor' => 'transparent',
                    'borderDash' => [5, 5],
                    'fill' => false,
                    'tension' => 0.4
                ]
            ]
        ];
    }

    /**
     * Get product/category data using Eloquent
     */
    public function getProductData($timeFrame = '6m', $chartType = 'bar')
    {
        // Get category distribution with product count and total value
        $categories = Product::select('category')
            ->selectRaw('COUNT(*) as product_count')
            ->selectRaw('SUM(price * stock) as total_value')
            ->selectRaw('AVG(price) as avg_price')
            ->groupBy('category')
            ->orderByDesc('total_value')
            ->get();

        $labels = $categories->pluck('category')->toArray();
        
        // Support different chart types
        $datasets = [];
        
        if ($chartType === 'pie' || $chartType === 'doughnut') {
            $datasets[] = [
                'label' => 'Total Inventory Value',
                'data' => $categories->pluck('total_value')->toArray(),
                'backgroundColor' => [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(139, 92, 246, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                ]
            ];
        } else {
            // Bar chart with multiple datasets
            $datasets = [
                [
                    'label' => 'Product Count',
                    'data' => $categories->pluck('product_count')->toArray(),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.8)',
                    'yAxisID' => 'y'
                ],
                [
                    'label' => 'Avg Price ($)',
                    'data' => $categories->pluck('avg_price')->toArray(),
                    'backgroundColor' => 'rgba(16, 185, 129, 0.8)',
                    'yAxisID' => 'y1'
                ]
            ];
        }

        return [
            'type' => $chartType,
            'labels' => $labels,
            'datasets' => $datasets
        ];
    }

    /**
     * Get customer segmentation data
     */
    public function getCustomerData($timeFrame = '6m', $chartType = 'doughnut')
    {
        $timeData = $this->parseTimeFrame($timeFrame);

        // Get new vs returning customers using optimized query
        $totalCustomers = Customer::count();
        
        // Customers with more than one order (returning)
        $returningCount = DB::table('orders')
            ->select('customer_id')
            ->whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']])
            ->groupBy('customer_id')
            ->havingRaw('COUNT(*) > 1')
            ->count();
        
        // Customers with exactly one order (new)
        $newCount = DB::table('orders')
            ->select('customer_id')
            ->whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']])
            ->groupBy('customer_id')
            ->havingRaw('COUNT(*) = 1')
            ->count();

        // Customers with no orders in period
        $inactiveCount = $totalCustomers - ($newCount + $returningCount);

        $labels = ['New Customers', 'Returning Customers', 'Inactive'];
        $data = [$newCount, $returningCount, $inactiveCount];
        
        // Filter out zeros for cleaner visualization
        $filteredLabels = [];
        $filteredData = [];
        foreach ($data as $index => $value) {
            if ($value > 0) {
                $filteredLabels[] = $labels[$index];
                $filteredData[] = $value;
            }
        }

        return [
            'type' => $chartType,
            'labels' => $filteredLabels,
            'datasets' => [
                [
                    'data' => $filteredData,
                    'backgroundColor' => [
                        '#3b82f6', 
                        '#10b981', 
                        '#f59e0b'
                    ]
                ]
            ]
        ];
    }

    /**
     * Get orders trend using optimized Eloquent
     */
    public function getOrdersTrendData($timeFrame = '6m')
    {
        $timeData = $this->parseTimeFrame($timeFrame);

        // Current period
        $currentPeriod = Order::whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']])
            ->select(
                DB::raw("DATE_FORMAT(order_date, '{$timeData['dbFormat']}') as period"),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        // Previous period
        $previousPeriod = Order::whereBetween('order_date', [$timeData['prevStart'], $timeData['prevEnd']])
            ->select(
                DB::raw("DATE_FORMAT(order_date, '{$timeData['dbFormat']}') as period"),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        // Format current data
        $currentData = [];
        foreach ($currentPeriod as $item) {
            $date = Carbon::parse($item->period);
            $label = $date->format($timeData['format']);
            $currentData[$label] = (int) $item->order_count;
        }

        // Format previous data
        $previousData = array_values($previousPeriod->pluck('order_count')->toArray());
        
        // Align data lengths
        $this->alignDataArrays($currentData, $previousData);

        return [
            'type' => 'line',
            'labels' => array_keys($currentData),
            'datasets' => [
                [
                    'label' => 'Order Count',
                    'data' => array_values($currentData),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                    'tension' => 0.4
                ],
                [
                    'label' => 'Previous Period',
                    'data' => $previousData,
                    'borderColor' => '#9ca3af',
                    'backgroundColor' => 'transparent',
                    'borderDash' => [5, 5],
                    'fill' => false,
                    'tension' => 0.4
                ]
            ]
        ];
    }

    /**
     * Get order status distribution
     */
    public function getOrderStatusData($timeFrame = '6m', $chartType = 'pie')
    {
        $timeData = $this->parseTimeFrame($timeFrame);

        $statusData = Order::whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']])
            ->select('status')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw('SUM(total_amount) as revenue')
            ->groupBy('status')
            ->get();

        return [
            'type' => $chartType,
            'labels' => $statusData->pluck('status')->map(fn($s) => ucfirst($s))->toArray(),
            'datasets' => [
                [
                    'label' => 'Order Count by Status',
                    'data' => $statusData->pluck('count')->toArray(),
                    'backgroundColor' => [
                        'rgba(34, 197, 94, 0.8)',   // success - green
                        'rgba(59, 130, 246, 0.8)',   // processing - blue
                        'rgba(245, 158, 11, 0.8)',   // pending - orange
                        'rgba(239, 68, 68, 0.8)',    // cancelled - red
                    ]
                ]
            ]
        ];
    }

    /**
     * Get orders table data
     */
    public function getOrdersData($timeFrame = '6m', $limit = 10, $status = null)
    {
        $query = Order::with('customer');

        if ($timeFrame !== 'all') {
            $timeData = $this->parseTimeFrame($timeFrame);
            $query->whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']]);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->latest('order_date')
            ->limit($limit)
            ->get();

        return $orders->map(function ($order) {
            return [
                'id' => $order->order_number,
                'customer' => $order->customer ? $order->customer->name : 'N/A',
                'customer_email' => $order->customer ? $order->customer->email : 'N/A',
                'product' => 'Mixed Products',
                'date' => $order->order_date->format('Y-m-d'),
                'amount' => '$' . number_format($order->total_amount, 2),
                'status' => ucfirst($order->status)
            ];
        })->toArray();
    }

    /**
     * Get orders as table format
     */
    public function getOrdersTable($timeFrame = '6m', $limit = 10)
    {
        return [
            'type' => 'table',
            'columns' => ['ID', 'Customer', 'Email', 'Date', 'Amount', 'Status'],
            'data' => $this->getOrdersData($timeFrame, $limit)
        ];
    }

    /**
     * Get top products by various metrics
     */
    public function getTopProducts($limit = 5, $metric = 'price', $chartType = 'bar')
    {
        $query = Product::select('name', 'category', 'price', 'stock')
            ->selectRaw('(price * stock) as inventory_value');

        switch ($metric) {
            case 'inventory_value':
                $query->orderByDesc(DB::raw('price * stock'));
                $dataLabel = 'Inventory Value ($)';
                $dataKey = 'inventory_value';
                break;
            case 'stock':
                $query->orderByDesc('stock');
                $dataLabel = 'Stock Quantity';
                $dataKey = 'stock';
                break;
            case 'low_stock':
                $query->orderBy('stock');
                $dataLabel = 'Stock Quantity';
                $dataKey = 'stock';
                break;
            case 'price':
            default:
                $query->orderByDesc('price');
                $dataLabel = 'Price ($)';
                $dataKey = 'price';
                break;
        }

        $products = $query->limit($limit)->get();

        return [
            'type' => $chartType,
            'labels' => $products->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => $dataLabel,
                    'data' => $products->pluck($dataKey)->toArray(),
                    'backgroundColor' => $chartType === 'pie' || $chartType === 'doughnut' 
                        ? [
                            'rgba(99, 102, 241, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(236, 72, 153, 0.8)',
                            'rgba(139, 92, 246, 0.8)',
                        ]
                        : 'rgba(99, 102, 241, 0.8)'
                ]
            ]
        ];
    }

    /**
     * Get individual product sales/inventory data (not grouped by category)
     */
    public function getIndividualProductSales($limit = 10, $sortBy = 'inventory_value', $chartType = 'bar')
    {
        $query = Product::select('name', 'category', 'price', 'stock')
            ->selectRaw('(price * stock) as inventory_value');

        // Sort options
        switch ($sortBy) {
            case 'price':
                $query->orderByDesc('price');
                $dataLabel = 'Product Price ($)';
                $dataKey = 'price';
                break;
            case 'stock':
                $query->orderByDesc('stock');
                $dataLabel = 'Stock Quantity';
                $dataKey = 'stock';
                break;
            case 'inventory_value':
            default:
                $query->orderByDesc(DB::raw('price * stock'));
                $dataLabel = 'Inventory Value ($)';
                $dataKey = 'inventory_value';
                break;
        }

        $products = $query->limit($limit)->get();

        return [
            'type' => $chartType,
            'labels' => $products->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => $dataLabel,
                    'data' => $products->pluck($dataKey)->toArray(),
                    'backgroundColor' => $chartType === 'pie' || $chartType === 'doughnut' 
                        ? [
                            'rgba(99, 102, 241, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(139, 92, 246, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(236, 72, 153, 0.8)',
                            'rgba(245, 101, 101, 0.8)',
                            'rgba(52, 211, 153, 0.8)',
                            'rgba(251, 146, 60, 0.8)',
                            'rgba(168, 85, 247, 0.8)',
                            'rgba(59, 130, 246, 0.8)',
                        ]
                        : 'rgba(99, 102, 241, 0.8)'
                ]
            ]
        ];
    }


    /**
     * Get revenue by customer segments
     */
    public function getRevenueByCustomer($timeFrame = '6m', $limit = 10, $chartType = 'bar')
    {
        $timeData = $this->parseTimeFrame($timeFrame);

        $topCustomers = Order::with('customer')
            ->whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']])
            ->select('customer_id')
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw('SUM(total_amount) as total_revenue')
            ->selectRaw('AVG(total_amount) as avg_order_value')
            ->groupBy('customer_id')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();

        $labels = $topCustomers->map(fn($item) => $item->customer ? $item->customer->name : 'Unknown')->toArray();

        return [
            'type' => $chartType,
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Total Revenue ($)',
                    'data' => $topCustomers->pluck('total_revenue')->toArray(),
                    'backgroundColor' => 'rgba(99, 102, 241, 0.8)',
                    'yAxisID' => 'y'
                ],
                [
                    'label' => 'Order Count',
                    'data' => $topCustomers->pluck('order_count')->toArray(),
                    'backgroundColor' => 'rgba(16, 185, 129, 0.8)',
                    'yAxisID' => 'y1'
                ]
            ]
        ];
    }

    /**
     * Get average order value trend
     */
    public function getAverageOrderValue($timeFrame = '6m')
    {
        $timeData = $this->parseTimeFrame($timeFrame);

        $avgOrderValue = Order::whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']])
            ->select(
                DB::raw("DATE_FORMAT(order_date, '{$timeData['dbFormat']}') as period"),
                DB::raw('AVG(total_amount) as avg_value')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $labels = [];
        $data = [];
        
        foreach ($avgOrderValue as $item) {
            $date = Carbon::parse($item->period);
            $labels[] = $date->format($timeData['format']);
            $data[] = round((float) $item->avg_value, 2);
        }

        return [
            'type' => 'line',
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Average Order Value ($)',
                    'data' => $data,
                    'borderColor' => '#8b5cf6',
                    'backgroundColor' => 'rgba(139, 92, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4
                ]
            ]
        ];
    }

    /**
     * Get key metrics summary
     */
    public function getMetricsSummary($timeFrame = '6m')
    {
        $timeData = $this->parseTimeFrame($timeFrame);

        $currentMetrics = Order::whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']])
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw('SUM(total_amount) as total_revenue')
            ->selectRaw('AVG(total_amount) as avg_order_value')
            ->first();

        $previousMetrics = Order::whereBetween('order_date', [$timeData['prevStart'], $timeData['prevEnd']])
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw('SUM(total_amount) as total_revenue')
            ->selectRaw('AVG(total_amount) as avg_order_value')
            ->first();

        $calculateChange = function($current, $previous) {
            if ($previous == 0) return 0;
            return round((($current - $previous) / $previous) * 100, 1);
        };

        return [
            'total_orders' => [
                'value' => (int) $currentMetrics->total_orders,
                'change' => $calculateChange($currentMetrics->total_orders, $previousMetrics->total_orders),
                'trend' => $currentMetrics->total_orders >= $previousMetrics->total_orders ? 'up' : 'down'
            ],
            'total_revenue' => [
                'value' => round((float) $currentMetrics->total_revenue, 2),
                'change' => $calculateChange($currentMetrics->total_revenue, $previousMetrics->total_revenue),
                'trend' => $currentMetrics->total_revenue >= $previousMetrics->total_revenue ? 'up' : 'down'
            ],
            'avg_order_value' => [
                'value' => round((float) $currentMetrics->avg_order_value, 2),
                'change' => $calculateChange($currentMetrics->avg_order_value, $previousMetrics->avg_order_value),
                'trend' => $currentMetrics->avg_order_value >= $previousMetrics->avg_order_value ? 'up' : 'down'
            ],
            'total_customers' => [
                'value' => Customer::count(),
                'change' => 0,
                'trend' => 'neutral'
            ]
        ];
    }

    /**
     * Helper: Align two data arrays to same length
     */
    private function alignDataArrays(&$currentData, &$previousData)
    {
        $countDiff = count($currentData) - count($previousData);
        
        if ($countDiff > 0) {
            // Pad previous data with zeros at the beginning
            $previousData = array_merge(array_fill(0, $countDiff, 0), $previousData);
        } elseif ($countDiff < 0) {
            // Slice previous data to match current
            $previousData = array_slice($previousData, abs($countDiff));
        }
    }

    /**
     * Convert any data to specified chart type
     */
    public function convertToChartType($data, $newChartType)
    {
        $data['type'] = $newChartType;
        
        // Adjust dataset properties based on chart type
        if (in_array($newChartType, ['pie', 'doughnut'])) {
            // For pie/doughnut, merge datasets if multiple exist
            if (count($data['datasets']) > 1) {
                $mergedData = [];
                $mergedLabels = [];
                
                foreach ($data['datasets'] as $dataset) {
                    $mergedData = array_merge($mergedData, $dataset['data']);
                }
                
                $data['datasets'] = [[
                    'data' => $mergedData,
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                    ]
                ]];
            }
        }
        
        return $data;
    }

    /**
     * Get conversational summary for a specific product
     */
    public function getSpecificProductInfo($productName)
    {
        $product = Product::where('name', 'like', "%{$productName}%")
            ->orWhere('name', 'ilike', "%{$productName}%")
            ->first();

        if (!$product) {
            return [
                'found' => false,
                'message' => "I couldn't find a product matching '{$productName}' in the inventory."
            ];
        }

        return [
            'found' => true,
            'product' => $product,
            'message' => "Found {$product->name} in {$product->category} category. It's priced at \${$product->price} with {$product->stock} units in stock. Total inventory value: \$" . number_format($product->price * $product->stock, 2) . "."
        ];
    }

    /**
     * Get conversational summary for a specific category
     */
    public function getSpecificCategoryInfo($categoryName)
    {
        $products = Product::where('category', 'like', "%{$categoryName}%")
            ->orWhere('category', 'ilike', "%{$categoryName}%")
            ->get();

        if ($products->isEmpty()) {
            return [
                'found' => false,
                'message' => "I couldn't find any products in the '{$categoryName}' category."
            ];
        }

        $totalProducts = $products->count();
        $totalValue = $products->sum(function($p) { return $p->price * $p->stock; });
        $avgPrice = $products->avg('price');
        $totalStock = $products->sum('stock');

        return [
            'found' => true,
            'category' => $products->first()->category,
            'stats' => [
                'total_products' => $totalProducts,
                'total_value' => $totalValue,
                'avg_price' => $avgPrice,
                'total_stock' => $totalStock
            ],
            'message' => "The {$products->first()->category} category has {$totalProducts} products with a total inventory value of \$" . number_format($totalValue, 2) . ". Average price is \$" . number_format($avgPrice, 2) . " and total stock is {$totalStock} units."
        ];
    }

    /**
     * Get overall sales summary
     */
    public function getOverallSalesSummary($timeFrame = '6m')
    {
        $timeData = $this->parseTimeFrame($timeFrame);

        $summary = Order::whereBetween('order_date', [$timeData['currentStart'], $timeData['currentEnd']])
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw('SUM(total_amount) as total_revenue')
            ->selectRaw('AVG(total_amount) as avg_order_value')
            ->selectRaw('MIN(total_amount) as min_order')
            ->selectRaw('MAX(total_amount) as max_order')
            ->first();

        return [
            'stats' => [
                'total_orders' => (int) $summary->total_orders,
                'total_revenue' => (float) $summary->total_revenue,
                'avg_order_value' => (float) $summary->avg_order_value,
                'min_order' => (float) $summary->min_order,
                'max_order' => (float) $summary->max_order
            ],
            'message' => "Over the {$timeFrame} period, we've had {$summary->total_orders} orders generating \$" . number_format($summary->total_revenue, 2) . " in revenue. The average order value is \$" . number_format($summary->avg_order_value, 2) . ", with orders ranging from \$" . number_format($summary->min_order, 2) . " to \$" . number_format($summary->max_order, 2) . "."
        ];
    }
}