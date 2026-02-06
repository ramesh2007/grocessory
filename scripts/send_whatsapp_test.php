<?php

// Simple CLI test script to call App\Services\WhatsAppService->sendMessage
// Usage: php scripts/send_whatsapp_test.php RECIPIENT_NUMBER "Message text"

require __DIR__ . '/../vendor/autoload.php';

// Bootstrap the Laravel application so we can use the service container if needed
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Create kernel to bootstrap framework (minimal bootstrap for facades/http)
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\WhatsAppService;

$argc = $_SERVER['argc'];
$argv = $_SERVER['argv'];

if ($argc < 3) {
    echo "Usage: php scripts/send_whatsapp_test.php RECIPIENT_NUMBER \"Message text\"\n";
    echo "Example: php scripts/send_whatsapp_test.php +971501234567 \"Hello from test\"\n";
    exit(1);
}

$to = $argv[1];
$text = $argv[2];

$service = new WhatsAppService();

echo "Sending test message to: $to\n";

$result = $service->sendMessage($to, $text);

echo "Result:\n";
print_r($result);

if (isset($result['response'])) {
    echo "Raw API response JSON:\n";
    echo json_encode($result['response'], JSON_PRETTY_PRINT) . "\n";
}

exit(0);
