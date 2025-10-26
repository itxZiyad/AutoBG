<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing API Configuration:\n\n";

echo "Pixian Key 1 ID: " . config('services.pixian.keys.0.id') . "\n";
echo "Pixian Key 1 Secret: " . config('services.pixian.keys.0.secret') . "\n\n";

echo "Pixian Key 2 ID: " . config('services.pixian.keys.1.id') . "\n";
echo "Pixian Key 2 Secret: " . config('services.pixian.keys.1.secret') . "\n\n";

echo "Remove.bg Key: " . config('services.removebg.key') . "\n\n";

// Test if keys are properly loaded
if (empty(config('services.pixian.keys.0.id'))) {
    echo "ERROR: Pixian Key 1 ID is empty!\n";
}
if (empty(config('services.pixian.keys.0.secret'))) {
    echo "ERROR: Pixian Key 1 Secret is empty!\n";
}
if (empty(config('services.removebg.key'))) {
    echo "ERROR: Remove.bg Key is empty!\n";
}

echo "\nConfiguration loaded successfully!\n";
