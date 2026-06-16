<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$prop = App\Models\Property::first();
echo "Property foto is: " . gettype($prop->foto) . "\n";
echo "Value: " . json_encode($prop->foto) . "\n";
