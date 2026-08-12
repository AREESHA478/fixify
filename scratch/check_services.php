<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$services = App\Models\Service::orderBy('id', 'desc')->get();
echo "Total Services in DB: " . $services->count() . "\n";
foreach ($services as $s) {
    echo "ID: {$s->id} | Provider ID: {$s->provider_id} | Title: {$s->title} | Price: {$s->price}\n";
}
