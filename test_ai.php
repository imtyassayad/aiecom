<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\DashboardChatService;

$service = new DashboardChatService();
$result = $service->processMessage("Show revenue for the last month");

echo "=== AI Response ===\n";
echo $result['response'] . "\n\n";

echo "=== Update Data ===\n";
if ($result['updateData']) {
    echo "Type: " . $result['updateData']['type'] . "\n";
    echo "Data: " . json_encode($result['updateData']['data'], JSON_PRETTY_PRINT) . "\n";
} else {
    echo "No update data generated\n";
}
