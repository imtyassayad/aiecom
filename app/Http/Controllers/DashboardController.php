<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // Assuming you have an Order model

class DashboardController extends Controller
{
    public function getOrders(Request $request)
    {
        // This method will return orders data in the format needed for the dashboard table
        // In a real implementation, you would fetch from your database
        
        $orders = [
            [
                'id' => '#ORD-1001',
                'customer' => 'John Doe',
                'product' => 'MacBook Pro 16"',
                'date' => '2024-01-15',
                'amount' => '$2,499.00',
                'status' => 'Delivered'
            ],
            [
                'id' => '#ORD-1002',
                'customer' => 'Jane Smith',
                'product' => 'iPhone 15 Pro Case',
                'date' => '2024-01-16',
                'amount' => '$49.00',
                'status' => 'Shipped'
            ],
            [
                'id' => '#ORD-1003',
                'customer' => 'Mike Johnson',
                'product' => 'Sony WH-1000XM5',
                'date' => '2024-01-17',
                'amount' => '$399.00',
                'status' => 'Processing'
            ],
            [
                'id' => '#ORD-1004',
                'customer' => 'Sarah Williams',
                'product' => 'iPad Air 256GB',
                'date' => '2024-01-18',
                'amount' => '$749.00',
                'status' => 'Processing'
            ],
            [
                'id' => '#ORD-1005',
                'customer' => 'David Brown',
                'product' => 'Apple Watch Series 9',
                'date' => '2024-01-19',
                'amount' => '$429.00',
                'status' => 'Shipped'
            ]
        ];

        return response()->json($orders);
    }

    public function getChartData(Request $request)
    {
        // This method will return chart data based on the request parameters
        $chartType = $request->get('type', 'revenue');
        $timeRange = $request->get('range', '6m'); // 6 months by default

        switch($chartType) {
            case 'revenue':
                return response()->json([
                    'type' => 'line',
                    'labels' => ['January', 'February', 'March', 'April', 'May', 'June'],
                    'data' => [12000, 19000, 15000, 25000, 22000, 30000]
                ]);
            case 'products':
                return response()->json([
                    'type' => 'bar',
                    'labels' => ['Electronics', 'Fashion', 'Home & Living', 'Beauty & Health'],
                    'data' => [45000, 32000, 28000, 15000]
                ]);
            case 'customers':
                return response()->json([
                    'type' => 'doughnut',
                    'labels' => ['New', 'Returning', 'VIP'],
                    'data' => [40, 45, 15]
                ]);
            default:
                return response()->json([
                    'type' => 'line',
                    'labels' => ['January', 'February', 'March', 'April', 'May', 'June'],
                    'data' => [12000, 19000, 15000, 25000, 22000, 30000]
                ]);
        }
    }
}