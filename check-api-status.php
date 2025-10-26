<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Http;

echo "=== API Status Check ===\n\n";

// Test Pixian Key 1
echo "Testing Pixian Key 1...\n";
$pixianKey1Id = config('services.pixian.keys.0.id');
$pixianKey1Secret = config('services.pixian.keys.0.secret');
$credentials1 = base64_encode($pixianKey1Id . ':' . $pixianKey1Secret);

try {
    // Create a small test image (1x1 pixel PNG)
    $testImage = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    
    $response = Http::timeout(30)
        ->withHeaders([
            'Authorization' => 'Basic ' . $credentials1,
        ])
        ->attach('image', $testImage, 'test.png')
        ->post('https://api.pixian.ai/api/v2/remove-background');
    
    echo "Status: " . $response->status() . "\n";
    echo "Response: " . substr($response->body(), 0, 500) . "\n\n";
    
    if ($response->status() == 402) {
        echo "⚠️  Pixian Key 1: QUOTA EXCEEDED (402 Payment Required)\n\n";
    } elseif ($response->status() == 429) {
        echo "⚠️  Pixian Key 1: RATE LIMIT EXCEEDED (429 Too Many Requests)\n\n";
    } elseif ($response->status() == 401) {
        echo "❌ Pixian Key 1: INVALID CREDENTIALS (401 Unauthorized)\n\n";
    } elseif ($response->successful()) {
        echo "✅ Pixian Key 1: WORKING\n\n";
    }
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
}

// Test Pixian Key 2
echo "Testing Pixian Key 2...\n";
$pixianKey2Id = config('services.pixian.keys.1.id');
$pixianKey2Secret = config('services.pixian.keys.1.secret');
$credentials2 = base64_encode($pixianKey2Id . ':' . $pixianKey2Secret);

try {
    $testImage = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    
    $response = Http::timeout(30)
        ->withHeaders([
            'Authorization' => 'Basic ' . $credentials2,
        ])
        ->attach('image', $testImage, 'test.png')
        ->post('https://api.pixian.ai/api/v2/remove-background');
    
    echo "Status: " . $response->status() . "\n";
    echo "Response: " . substr($response->body(), 0, 500) . "\n\n";
    
    if ($response->status() == 402) {
        echo "⚠️  Pixian Key 2: QUOTA EXCEEDED (402 Payment Required)\n\n";
    } elseif ($response->status() == 429) {
        echo "⚠️  Pixian Key 2: RATE LIMIT EXCEEDED (429 Too Many Requests)\n\n";
    } elseif ($response->status() == 401) {
        echo "❌ Pixian Key 2: INVALID CREDENTIALS (401 Unauthorized)\n\n";
    } elseif ($response->successful()) {
        echo "✅ Pixian Key 2: WORKING\n\n";
    }
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
}

// Test Remove.bg
echo "Testing Remove.bg...\n";
$removebgKey = config('services.removebg.key');

try {
    $testImage = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    
    $response = Http::timeout(30)
        ->withHeaders([
            'X-Api-Key' => $removebgKey,
        ])
        ->attach('image_file', $testImage, 'test.png')
        ->post('https://api.remove.bg/v1.0/removebg', [
            'size' => 'auto',
        ]);
    
    echo "Status: " . $response->status() . "\n";
    echo "Response: " . substr($response->body(), 0, 500) . "\n\n";
    
    if ($response->status() == 402) {
        echo "⚠️  Remove.bg: QUOTA EXCEEDED (402 Payment Required)\n\n";
    } elseif ($response->status() == 429) {
        echo "⚠️  Remove.bg: RATE LIMIT EXCEEDED (429 Too Many Requests)\n\n";
    } elseif ($response->status() == 403) {
        echo "⚠️  Remove.bg: FORBIDDEN / QUOTA EXCEEDED (403)\n\n";
    } elseif ($response->status() == 401) {
        echo "❌ Remove.bg: INVALID API KEY (401 Unauthorized)\n\n";
    } elseif ($response->successful()) {
        echo "✅ Remove.bg: WORKING\n\n";
    }
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
}

echo "=== Check Complete ===\n";
