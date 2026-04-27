<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$returned = \App\Models\Loan::where('status', 'returned')->get();
echo $returned->count() . " returned\n";
foreach ($returned as $loan) {
    echo $loan->id . ' | ' . $loan->return_date . "\n";
}
