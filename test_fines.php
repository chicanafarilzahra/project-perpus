<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Loan;

echo "Testing fines:\n";

$loans = Loan::with(['user', 'book'])->get();

foreach($loans as $loan) {
    $fine = $loan->calculateFine();
    if($fine == 2000 || $fine == 4000) {
        echo $loan->user->name . ' - ' . $loan->book->judul . ' - Fine: ' . $fine . PHP_EOL;
    }
}

echo "Done.\n";
